<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Liste des produits (API)
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Filtres
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('sku', 'LIKE', "%{$search}%")
                    ->orWhere('barcode', 'LIKE', "%{$search}%")
                    ->orWhere('brand', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $query->whereBetween('selling_price', [$request->min_price, $request->max_price]);
        }

        if ($request->has('stock_status')) {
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
            }
        }

        // Tri
        $sort = $request->sort ?? 'created_at';
        $order = $request->order ?? 'desc';
        $query->orderBy($sort, $order);

        $products = $query->paginate($request->per_page ?? 20);

        return new ProductCollection($products);
    }

    /**
     * Créer un produit
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_threshold' => 'required|integer|min:0',
            'max_stock_threshold' => 'required|integer|min:0',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'specifications' => 'nullable|json',
            'warranty_months' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_discount_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Générer SKU unique
        $sku = 'SKU-' . strtoupper(Str::random(10));
        while (Product::where('sku', '=', $sku)->exists()) {
            $sku = 'SKU-' . strtoupper(Str::random(10));
        }

        $data = $validator->validated();
        $data['sku'] = $sku;

        // Gérer l'image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Gérer les spécifications
        if ($request->has('specifications')) {
            $data['specifications'] = json_decode($request->specifications, true);
        }

        $product = Product::create($data);

        // Log du stock initial
        if ($product->stock_quantity > 0) {
            $product->stockMovements()->create([
                'type' => 'initial',
                'quantity' => $product->stock_quantity,
                'notes' => 'Stock initial à la création',
                'user_id' => Auth::id(),
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Produit créé avec succès',
            'data' => new ProductResource($product->load(['category', 'supplier']))
        ], 201);
    }

    /**
     * Afficher un produit
     */
    public function show($id)
    {
        $product = Product::with(['category', 'supplier', 'stockMovements.user'])->findOrFail($id);

        // Incrémenter les vues
        $product->increment('views_count', 1);

        // Produits similaires
        $similar = Product::where('category_id', '=', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(5)
            ->get();

        return response()->json([
            'status' => true,
            'data' => new ProductResource($product),
            'similar' => ProductResource::collection($similar)
        ]);
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'short_description' => 'nullable|string',
            'category_id' => 'sometimes|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_price' => 'sometimes|numeric|min:0',
            'selling_price' => 'sometimes|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'sometimes|integer|min:0',
            'min_stock_threshold' => 'sometimes|integer|min:0',
            'max_stock_threshold' => 'sometimes|integer|min:0',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'specifications' => 'nullable|json',
            'warranty_months' => 'sometimes|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_discount_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // Gérer l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Gérer les spécifications
        if ($request->has('specifications')) {
            $data['specifications'] = json_decode($request->specifications, true);
        }

        // Vérifier le changement de stock
        if ($request->has('stock_quantity')) {
            $oldStock = $product->stock_quantity;
            $newStock = $request->stock_quantity;

            if ($oldStock != $newStock) {
                $product->stockMovements()->create([
                    'type' => 'adjustment',
                    'quantity' => $newStock - $oldStock,
                    'old_quantity' => $oldStock,
                    'new_quantity' => $newStock,
                    'notes' => 'Ajustement manuel du stock',
                    'user_id' => Auth::id(),
                ]);
            }
        }

        $product->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Produit mis à jour avec succès',
            'data' => new ProductResource($product->load(['category', 'supplier']))
        ]);
    }

    /**
     * Supprimer un produit
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Vérifier si le produit a des commandes
        if ($product->orderItems()->count() > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Impossible de supprimer un produit qui a des commandes'
            ], 422);
        }

        // Supprimer l'image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Produit supprimé avec succès'
        ]);
    }

    /**
     * Mettre à jour le stock
     */
    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|not_in:0',
            'type' => 'required|in:add,remove,adjust',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $oldQuantity = $product->stock_quantity;
        $newQuantity = $oldQuantity;

        switch ($request->type) {
            case 'add':
                $newQuantity += $request->quantity;
                break;
            case 'remove':
                if ($oldQuantity < $request->quantity) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Stock insuffisant'
                    ], 422);
                }
                $newQuantity -= $request->quantity;
                break;
            case 'adjust':
                $newQuantity = $request->quantity;
                break;
        }

        $product->update(['stock_quantity' => $newQuantity]);

        // Log du mouvement
        $product->stockMovements()->create([
            'type' => $request->type,
            'quantity' => $newQuantity - $oldQuantity,
            'old_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'notes' => $request->notes,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Stock mis à jour',
            'data' => [
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'stock_status' => $product->stock_status
            ]
        ]);
    }

    /**
     * Recherche de produits (autocomplete)
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('sku', 'LIKE', "%{$query}%")
            ->orWhere('barcode', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'sku', 'selling_price', 'image', 'stock_quantity']);

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * Export des produits en CSV
     */
    public function export()
    {
        $products = Product::with(['category'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="produits_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'SKU',
                'Nom',
                'Catégorie',
                'Prix Achat',
                'Prix Vente',
                'Stock',
                'Seuil Min',
                'Marque',
                'Modèle',
                'Statut'
            ]);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->sku,
                    $product->name,
                    $product->category->name ?? '',
                    $product->purchase_price,
                    $product->selling_price,
                    $product->stock_quantity,
                    $product->min_stock_threshold,
                    $product->brand ?? '',
                    $product->model ?? '',
                    $product->is_active ? 'Actif' : 'Inactif'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
