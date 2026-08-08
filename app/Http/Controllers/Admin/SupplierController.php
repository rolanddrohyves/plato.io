<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    /**
     * Afficher la liste des fournisseurs
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // Recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'LIKE', "%{$search}%")
                    ->orWhere('contact_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('tax_id', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Tri
        $sortField = $request->get('sort', 'company_name');
        $sortOrder = $request->get('order', 'asc');

        // Vérifier que le champ de tri est valide
        $allowedSorts = ['company_name', 'contact_name', 'email', 'status', 'created_at'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder);
        } else {
            $query->orderBy('company_name', 'asc');
        }

        $suppliers = $query->withCount('products')->paginate(20);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('admin.suppliers.create');
    }

    /**
     * Enregistrer un nouveau fournisseur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:100|unique:suppliers,tax_id',
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,blocked',
        ]);

        try {
            $supplier = Supplier::create($validated);

            return redirect()
                ->route('admin.suppliers.index')
                ->with('success', 'Fournisseur créé avec succès !');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du fournisseur : ' . $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'un fournisseur
     */
    public function show(Supplier $supplier)
    {
        $supplier->load(['products' => function ($query) {
            $query->select('id', 'name', 'sku', 'selling_price', 'stock_quantity', 'image')
                ->where('is_active', '=', true)
                ->limit(10);
        }]);

        $productCount = $supplier->products()->count();
        $totalStockValue = $supplier->products()->sum('purchase_price');
        $activeProducts = $supplier->products()->where('is_active', '=', true)->count();

        return view('admin.suppliers.show', compact(
            'supplier',
            'productCount',
            'totalStockValue',
            'activeProducts'
        ));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    /**
     * Mettre à jour un fournisseur
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('suppliers')->ignore($supplier->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'tax_id' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('suppliers')->ignore($supplier->id),
            ],
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,blocked',
        ]);

        try {
            $supplier->update($validated);

            return redirect()
                ->route('admin.suppliers.index')
                ->with('success', 'Fournisseur mis à jour avec succès !');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour du fournisseur : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un fournisseur
     */
    public function destroy(Supplier $supplier)
    {
        // Vérifier si le fournisseur a des produits
        if ($supplier->products()->count() > 0) {
            return back()->with(
                'error',
                'Impossible de supprimer ce fournisseur car il est associé à ' .
                    $supplier->products()->count() . ' produit(s).'
            );
        }

        try {
            Supplier::destroy($supplier->id);

            return redirect()
                ->route('admin.suppliers.index')
                ->with('success', 'Fournisseur supprimé avec succès !');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Exporter les fournisseurs en CSV
     */
    public function export()
    {
        $suppliers = Supplier::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="fournisseurs_' . date('Y-m-d') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($suppliers) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV avec BOM pour Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes
            fputcsv($file, [
                'ID',
                'Entreprise',
                'Contact',
                'Email',
                'Téléphone',
                'Adresse',
                'Ville',
                'État/Région',
                'Code postal',
                'Pays',
                'N° TVA',
                'Site web',
                'Statut',
                'Produits',
                'Date création',
            ]);

            foreach ($suppliers as $supplier) {
                fputcsv($file, [
                    $supplier->id,
                    $supplier->company_name,
                    $supplier->contact_name,
                    $supplier->email,
                    $supplier->phone,
                    $supplier->address ?? '',
                    $supplier->city ?? '',
                    $supplier->state ?? '',
                    $supplier->postal_code ?? '',
                    $supplier->country ?? '',
                    $supplier->tax_id ?? '',
                    $supplier->website ?? '',
                    $supplier->status,
                    $supplier->products()->count(),
                    $supplier->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Rechercher des fournisseurs (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return response()->json([]);
        }

        $suppliers = Supplier::where('company_name', 'LIKE', "%{$query}%")
            ->orWhere('contact_name', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get(['id', 'company_name', 'contact_name', 'email', 'phone']);

        return response()->json($suppliers);
    }

    /**
     * Changer le statut d'un fournisseur
     */
    public function toggleStatus(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive,blocked',
        ]);

        try {
            $supplier->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'status' => $supplier->status,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut',
            ], 500);
        }
    }

    /**
     * Obtenir les produits d'un fournisseur (AJAX)
     */
    public function products(Supplier $supplier)
    {
        $products = $supplier->products()
            ->where('is_active', true)
            ->select('id', 'name', 'sku', 'selling_price', 'stock_quantity')
            ->get();

        return response()->json([
            'supplier' => $supplier->company_name,
            'products' => $products,
        ]);
    }
}
