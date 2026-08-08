<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Produits en vedette
        $featuredProducts = Product::where('is_featured', '=', true)
            ->where('is_active', '=', true)
            ->limit(8)
            ->get();

        // Nouveaux produits
        $newProducts = Product::where('is_new', '=', true)
            ->where('is_active', '=', true)
            ->limit(8)
            ->get();

        // Meilleures ventes
        $bestSellers = Product::where('is_best_seller', '=', true)
            ->where('is_active', '=', true)
            ->limit(8)
            ->get();

        // Catégories
        $categories = Category::where('is_active', '=', true)
            ->withCount('products')
            ->limit(6)
            ->get();

        // Statistiques
        $stats = [
            'products' => Product::where('is_active', '=', true)->count('*'),
            'categories' => Category::where('is_active', '=', true)->count('*'),
            'clients' => \App\Models\Client::query()->count('*'),
        ];

        return view('front.home', compact(
            'featuredProducts',
            'newProducts',
            'bestSellers',
            'categories',
            'stats'
        ));
    }
}
