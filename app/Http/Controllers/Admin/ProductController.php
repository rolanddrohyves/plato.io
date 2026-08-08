<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Afficher la liste des produits
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        // Recherche
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('sku', 'LIKE', "%{$request->search}%")
                    ->orWhere('barcode', 'LIKE', "%{$request->search}%")
                    ->orWhere('brand', 'LIKE', "%{$request->search}%")
                    ->orWhere('model', 'LIKE', "%{$request->search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par statut de stock
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $query->where('stock_quantity', '>', 0);
                    break;
                case 'low_stock':
                    $query->whereColumn('stock_quantity', '<=', 'min_stock_threshold')
                        ->where('stock_quantity', '>', 0);
                    break;
                case 'out_of_stock':
                    $query->where('stock_quantity', '<=', 0);
                    break;
            }
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::where('is_active', '=', true)->orderBy('name', 'asc')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $categories = Category::where('is_active', '=', true)
            ->orderBy('name', 'asc')
            ->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau produit
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_threshold' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'warranty_months' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
        ]);

        // Générer le SKU
        $validated['sku'] = 'SKU-' . strtoupper(Str::random(10));
        while (Product::where('sku', '=', $validated['sku'])->exists()) {
            $validated['sku'] = 'SKU-' . strtoupper(Str::random(10));
        }

        // Générer le slug
        $validated['slug'] = Str::slug($validated['name']);
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Product::where('slug', '=', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Valeurs par défaut
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_new'] = $request->has('is_new') ?: true;
        $validated['is_best_seller'] = $request->has('is_best_seller');

        // Traiter l'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products', $filename, 'public');
            $validated['image'] = $imagePath;
        }

        $product = Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès');
    }

    /**
     * Afficher les détails d'un produit
     */
    public function show(Product $product)
    {
        $product->load(['category', 'orderItems', 'stockMovements']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', '=', true)
            ->orderBy('name', 'asc')
            ->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_threshold' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'warranty_months' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
        ]);

        // Mettre à jour le slug si le nom change
        if ($product->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
            $originalSlug = $validated['slug'];
            $count = 1;
            while (Product::where('slug', '=', $validated['slug'])
                ->where('id', '!=', $product->id)
                ->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count++;
            }
        }

        // Valeurs par défaut
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_new'] = $request->has('is_new');
        $validated['is_best_seller'] = $request->has('is_best_seller');

        // Traiter l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $image = $request->file('image');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products', $filename, 'public');
            $validated['image'] = $imagePath;
        } else {
            // Garder l'image existante
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès');
    }

    /**
     * Supprimer un produit
     */
    public function destroy(Product $product)
    {
        // Vérifier si le produit a des commandes
        if ($product->orderItems()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un produit qui a des commandes');
        }

        // Supprimer l'image
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        Product::destroy($product->id);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès');
    }

    /**
     * Activer/Désactiver un produit
     */
    public function toggleStatus(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return back()->with(
            'success',
            'Produit ' . ($product->is_active ? 'activé' : 'désactivé') . ' avec succès'
        );
    }

    /**
     * Mettre en avant / retirer de la une
     */
    public function toggleFeatured(Product $product)
    {
        $product->is_featured = !$product->is_featured;
        $product->save();

        return back()->with(
            'success',
            'Produit ' . ($product->is_featured ? 'mis en avant' : 'retiré de la une') . ' avec succès'
        );
    }

    /**
     * Supprimer uniquement l'image du produit
     */
    public function deleteImage(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Image supprimée avec succès'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Aucune image à supprimer'
        ], 404);
    }

    /**
     * Exporter les produits en CSV
     */
    public function export()
    {
        $products = Product::with('category')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="produits_' . date('Y-m-d_H-i-s') . '.csv"',
        ];

        $callback = function () use ($products) {
            $handle = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($handle, [
                'ID',
                'Nom',
                'Catégorie',
                'SKU',
                'Prix d\'achat',
                'Prix de vente',
                'Quantité en stock',
                'Seuil d\'alerte',
                'Statut',
                'Créé le'
            ]);

            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->id,
                    $product->name,
                    $product->category->name ?? 'N/A',
                    $product->sku,
                    $product->purchase_price,
                    $product->selling_price,
                    $product->stock_quantity,
                    $product->min_stock_threshold,
                    $product->is_active ? 'Actif' : 'Inactif',
                    $product->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
