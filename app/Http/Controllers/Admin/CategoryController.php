<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('position', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('is_active', '=', true)
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'slug' => 'nullable|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'position' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'seo_meta' => 'nullable|array',
        ]);

        // Générer le slug si non fourni
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // S'assurer que le slug est unique
        $slug = $validated['slug'];
        $counter = 1;
        while (Category::where('slug', '=', $slug)->exists()) {
            $slug = $validated['slug'] . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        // Traiter les métadonnées SEO
        if ($request->has('seo_meta')) {
            $validated['seo_meta'] = json_encode($request->seo_meta);
        }

        $validated['is_active'] = $request->has('is_active');

        $category = Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès !');
    }

    public function show(Category $category)
    {
        $category->load(['children']);
        $productCount = $category->products()->count();
        $products = $category->products()->paginate(20);
        $childCategories = $category->children;

        return view('admin.categories.show', compact('category', 'productCount', 'childCategories', 'products'));
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->where('is_active', '=', true)
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'position' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'seo_meta' => 'nullable|array',
        ]);

        // Générer le slug si non fourni
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Traiter les métadonnées SEO
        if ($request->has('seo_meta')) {
            $validated['seo_meta'] = json_encode($request->seo_meta);
        }

        $validated['is_active'] = $request->has('is_active');

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès !');
    }

    public function destroy(Category $category)
    {
        // Vérifier si la catégorie a des produits
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }

        // Vérifier si la catégorie a des sous-catégories
        if ($category->children()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer cette catégorie car elle contient des sous-catégories.');
        }

        Category::destroy($category->id);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }
}
