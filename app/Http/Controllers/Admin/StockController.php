<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    /**
     * Afficher la gestion du stock
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('sku', 'LIKE', "%{$search}%")
                    ->orWhere('barcode', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut de stock
        if ($request->has('stock_status') && $request->stock_status != '') {
            switch ($request->stock_status) {
                case 'in_stock':
                    $query->where('stock_quantity', '>', 0);
                    break;
                case 'low_stock':
                    $query->whereColumn('stock_quantity', '<=', 'min_stock_threshold')
                        ->where('stock_quantity', '>', 0);
                    break;
                case 'out_of_stock':
                    $query->where('stock_quantity', 0);
                    break;
                case 'overstock':
                    $query->whereColumn('stock_quantity', '>=', 'max_stock_threshold');
                    break;
            }
        }

        // Filtre par fournisseur
        if ($request->has('supplier') && $request->supplier != '') {
            $query->where('supplier_id', $request->supplier);
        }

        // Tri
        $sortField = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');
        $allowedSorts = ['name', 'sku', 'stock_quantity', 'purchase_price', 'selling_price', 'created_at'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder);
        }

        $products = $query->paginate(20);

        // Statistiques
        $stats = [
            'total_products' => Product::query()->count('*'),
            'total_value' => Product::sum(DB::raw('stock_quantity * purchase_price')),
            'low_stock' => Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')->count('*'),
            'total_movements' => StockMovement::query()->count('*'),
        ];

        $suppliers = Supplier::where('status', '=', 'active')->get();

        return view('admin.stock.index', compact('products', 'stats', 'suppliers'));
    }

    /**
     * Afficher l'historique des mouvements de stock
     */
    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'user']);

        // Filtre par produit
        if ($request->has('product_id') && $request->product_id != '') {
            $query->where('product_id', $request->product_id);
        }

        // Filtre par type
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        // Filtre par date
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtre par utilisateur
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(30);

        $products = Product::select('id', 'name', 'sku')->orderBy('name', 'asc')->get();
        $typeStats = StockMovement::select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        return view('admin.stock.movements', compact('movements', 'products', 'typeStats'));
    }

    /**
     * Afficher les produits en stock faible
     */
    public function lowStock()
    {
        $products = Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')
            ->with(['category', 'supplier'])
            ->orderBy('stock_quantity', 'asc')
            ->get();

        $stats = [
            'total_low_stock' => $products->count(),
            'total_value' => $products->sum(DB::raw('stock_quantity * purchase_price')),
            'out_of_stock' => $products->where('stock_quantity', '=', 0)->count(),
        ];

        return view('admin.stock.low', compact('products', 'stats'));
    }

    /**
     * Enregistrer un mouvement de stock
     */
    public function movement(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:add,remove,adjust',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $oldQuantity = $product->stock_quantity;
            $newQuantity = $oldQuantity;

            switch ($request->type) {
                case 'add':
                    $newQuantity += $request->quantity;
                    break;
                case 'remove':
                    if ($oldQuantity < $request->quantity) {
                        throw new \Exception('Stock insuffisant. Quantité disponible: ' . $oldQuantity);
                    }
                    $newQuantity -= $request->quantity;
                    break;
                case 'adjust':
                    $newQuantity = $request->quantity;
                    break;
            }

            // Mettre à jour le stock du produit
            $product->update(['stock_quantity' => $newQuantity]);

            // Créer le mouvement
            $movement = StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'quantity' => $newQuantity - $oldQuantity,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'notes' => $request->notes,
                'reference' => $this->generateReference($request->type),
            ]);

            DB::commit();

            // Notification si stock faible
            if ($newQuantity <= $product->min_stock_threshold && $newQuantity > 0) {
                $this->sendLowStockAlert($product);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Stock mis à jour avec succès',
                    'data' => [
                        'product' => $product,
                        'movement' => $movement,
                    ]
                ]);
            }

            return redirect()
                ->route('admin.stock.index')
                ->with('success', 'Stock mis à jour avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }

            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Obtenir l'historique d'un produit (AJAX)
     */
    public function productHistory($id)
    {
        $product = Product::findOrFail($id);

        $movements = $product->stockMovements()
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'stock_quantity' => $product->stock_quantity,
                'min_stock_threshold' => $product->min_stock_threshold,
            ],
            'movements' => $movements->map(function ($movement) {
                return [
                    'id' => $movement->id,
                    'type' => $movement->type,
                    'type_label' => $movement->type_label,
                    'quantity' => $movement->quantity,
                    'old_quantity' => $movement->old_quantity,
                    'new_quantity' => $movement->new_quantity,
                    'notes' => $movement->notes,
                    'user' => $movement->user ? $movement->user->name : 'N/A',
                    'created_at' => $movement->created_at->format('d/m/Y H:i'),
                ];
            }),
        ]);
    }

    /**
     * Exporter le stock en CSV
     */
    public function export()
    {
        $products = Product::with(['category', 'supplier'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="stock_' . date('Y-m-d') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // BOM pour Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes
            fputcsv($file, [
                'SKU',
                'Nom du produit',
                'Catégorie',
                'Fournisseur',
                'Stock actuel',
                'Seuil minimum',
                'Seuil maximum',
                'Prix d\'achat',
                'Valeur du stock',
                'Statut',
                'Dernière mise à jour',
            ]);

            foreach ($products as $product) {
                $status = $product->stock_status;
                $statusLabels = [
                    'in_stock' => 'En stock',
                    'low_stock' => 'Stock faible',
                    'out_of_stock' => 'Rupture',
                    'overstock' => 'Surabondant',
                ];

                fputcsv($file, [
                    $product->sku,
                    $product->name,
                    $product->category->name ?? 'N/A',
                    $product->supplier->company_name ?? 'N/A',
                    $product->stock_quantity,
                    $product->min_stock_threshold,
                    $product->max_stock_threshold ?? 'N/A',
                    $product->purchase_price,
                    $product->stock_quantity * $product->purchase_price,
                    $statusLabels[$status] ?? $status,
                    $product->updated_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Afficher les alertes de stock
     */
    public function alerts()
    {
        $lowStock = Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->with(['category', 'supplier'])
            ->get();

        $outOfStock = Product::where('stock_quantity', '=', 0)
            ->with(['category', 'supplier'])
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.stock.alerts', compact('lowStock', 'outOfStock', 'recentMovements'));
    }

    /**
     * Générer une référence pour le mouvement
     */
    private function generateReference($type)
    {
        $prefixes = [
            'add' => 'ENT',
            'remove' => 'SOR',
            'adjust' => 'AJU',
            'initial' => 'INI',
        ];

        $prefix = $prefixes[$type] ?? 'STK';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));

        return $prefix . '-' . $date . '-' . $random;
    }

    /**
     * Envoyer une alerte de stock faible
     */
    private function sendLowStockAlert($product)
    {
        // À implémenter : notification email, SMS, etc.
        // Log::warning('Stock faible pour le produit: ' . $product->name, [
        //     'product_id' => $product->id,
        //     'stock' => $product->stock_quantity,
        //     'threshold' => $product->min_stock_threshold,
        // ]);
    }

    /**
     * Réapprovisionner un produit
     */
    public function restock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $oldQuantity = $product->stock_quantity;
            $newQuantity = $oldQuantity + $request->quantity;

            $product->update(['stock_quantity' => $newQuantity]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'add',
                'quantity' => $request->quantity,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'notes' => $request->notes ?: 'Réapprovisionnement',
                'reference' => $this->generateReference('add'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produit réapprovisionné avec succès',
                'data' => [
                    'product' => $product,
                    'new_stock' => $newQuantity,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les statistiques du stock (AJAX)
     */
    public function getStats()
    {
        $stats = [
            'total_products' => Product::query()->count('*'),
            'total_stock_value' => Product::sum(DB::raw('stock_quantity * purchase_price')),
            'low_stock_count' => Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')->count('*'),
            'out_of_stock_count' => Product::where('stock_quantity', '=', 0)->count('*'),
            'total_movements' => StockMovement::query()->count('*'),
            'last_movement' => StockMovement::latest('created_at')->first()?->created_at->format('d/m/Y H:i'),
        ];

        return response()->json($stats);
    }
}
