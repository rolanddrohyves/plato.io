<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->inStock();

        // Filtre par catégorie
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par prix
        if ($request->has('min_price') && $request->has('max_price')) {
            $query->whereBetween('selling_price', [$request->min_price, $request->max_price]);
        }

        // Recherche
        if ($request->has('search')) {
            $query->search($request->search);
        }

        // Tri
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'popular':
                $query->orderBy('sales_count', 'desc');
                break;
            case 'rating':
                $query->orderBy('average_rating', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);

        // Catégories pour le filtre
        $categories = Category::where('is_active', true)->get();

        // Prix min/max pour le filtre
        $priceRange = [
            'min' => Product::min('selling_price') ?? 0,
            'max' => Product::max('selling_price') ?? 1000000,
        ];

        return view('front.shop', compact('products', 'categories', 'priceRange'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->inStock()
            ->paginate(12);

        return view('front.category', compact('category', 'products'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Incrémenter les vues
        $product->increment('views_count');

        // Produits similaires
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inStock()
            ->limit(6)
            ->get();

        return view('front.product', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $products = Product::search($query)
            ->where('is_active', true)
            ->inStock()
            ->paginate(12);

        return view('front.search', compact('products', 'query'));
    }
}
