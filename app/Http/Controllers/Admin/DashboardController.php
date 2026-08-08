<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'revenue' => Order::where('status', '=', 'delivered')->sum('total') ?? 0,
            'orders' => Order::query()->count('*'),
            'clients' => Client::query()->count('*'),
            'products' => Product::query()->count('*'),
            'pending_orders' => Order::where('status', '=', 'pending')->count('*'),
            'low_stock' => Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')->count('*'),
            'users' => User::query()->count('*'),
        ];

        // Dernières commandes
        $recentOrders = Order::with(['client', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Ventes mensuelles (12 derniers mois)
        $monthlySales = Order::where('status', '=', 'delivered')
            ->whereYear('created_at', '=', Carbon::now()->year)
            ->selectRaw('EXTRACT(MONTH FROM created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        // Top 5 produits
        $topProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
            $query->selectRaw('SUM(quantity)');
        }])
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentOrders',
            'monthlySales',
            'topProducts'
        ));
    }

    public function analytics()
    {
        // Données pour les graphiques avancés
        $data = [
            'sales_by_day' => Order::where('status', '=', 'delivered')
                ->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()])
                ->selectRaw('DATE(created_at) as date, SUM(total) as total')
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get(),

            'orders_by_status' => Order::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),

            'top_categories' => Product::select('categories.name', DB::raw('COUNT(products.id) as count'))
                ->join('categories', 'products.category_id', '=', 'categories.id', 'inner', false)
                ->groupBy('categories.name')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('admin.dashboard.analytics', compact('data'));
    }

    public function stats()
    {
        return response()->json([
            'revenue' => Order::where('status', '=', 'delivered')->sum('total'),
            'orders' => Order::query()->count('*'),
            'clients' => Client::query()->count('*'),
            'products' => Product::query()->count('*'),
        ]);
    }
}
