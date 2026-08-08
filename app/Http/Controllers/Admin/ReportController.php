<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $query = Order::query();

        // Filtres
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', '=', $request->status);
        }

        // Statistiques globales
        $totalRevenue = $query->clone()->where('status', '=', 'delivered')->sum('total');
        $totalOrders = $query->clone()->count('*');
        $averageCart = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $conversionRate = $this->calculateConversionRate();

        // Données mensuelles (12 derniers mois)
        $monthlyData = Order::where('status', '=', 'delivered')
            ->whereYear('created_at', '=', Carbon::now()->year)
            ->selectRaw('EXTRACT(MONTH FROM created_at) as month, COUNT(*) as count, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $monthlyLabels = [];
        $monthlyValues = [];
        foreach ($monthlyData as $data) {
            $monthlyLabels[] = Carbon::create()->month($data->month)->format('M');
            $monthlyValues[] = $data->total;
        }
        $monthlyData = $monthlyValues;

        // Ventes par catégorie
        $categorySales = Product::select('categories.name', DB::raw('SUM(order_items.total) as total'))
            ->join('categories', 'products.category_id', '=', 'categories.id', 'inner', false)
            ->join('order_items', 'products.id', '=', 'order_items.product_id', 'inner', false)
            ->join('orders', 'order_items.order_id', '=', 'orders.id', 'inner', false)
            ->where('orders.status', '=', 'delivered')
            ->groupBy('categories.name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $categoryLabels = $categorySales->pluck('name')->toArray();
        $categoryData = $categorySales->pluck('total')->toArray();

        // Top 10 produits
        $topProducts = Product::select('products.*', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id', 'inner', false)
            ->join('orders', 'order_items.order_id', '=', 'orders.id', 'inner', false)
            ->where('orders.status', '=', 'delivered')
            ->groupBy('products.id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        $topProductsLabels = $topProducts->pluck('name')->toArray();
        $topProductsData = $topProducts->map(function ($p) {
            return $p->orderItems->sum('total');
        })->toArray();

        // Statut des commandes
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $statusLabels = $statusCounts->pluck('status')->toArray();
        $statusData = $statusCounts->pluck('count')->toArray();

        // Détail des ventes (périodes)
        $salesData = $this->getSalesDetail();

        return view('admin.reports.sales', compact(
            'totalRevenue',
            'totalOrders',
            'averageCart',
            'conversionRate',
            'monthlyLabels',
            'monthlyData',
            'categoryLabels',
            'categoryData',
            'topProductsLabels',
            'topProductsData',
            'statusLabels',
            'statusData',
            'salesData'
        ));
    }

    public function products()
    {
        $totalProducts = Product::query()->count('*');
        $activeProducts = Product::where('is_active', '=', true)->count('*');
        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')->count('*');
        $stockValue = Product::sum(DB::raw('stock_quantity * purchase_price'));

        $topProducts = Product::select('products.*', DB::raw('SUM(order_items.quantity) as total_sold, SUM(order_items.total) as total_revenue'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id', 'inner', false)
            ->join('orders', 'order_items.order_id', '=', 'orders.id', 'inner', false)
            ->where('orders.status', '=', 'delivered')
            ->groupBy('products.id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        $lowStockList = Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')
            ->orderBy('stock_quantity', 'asc')
            ->limit(20)
            ->get();

        $products = Product::with(['category'])
            ->withCount(['orderItems as total_sold' => function ($q) {
                $q->select(DB::raw('SUM(quantity)'));
            }])
            ->withSum(['orderItems as total_revenue'], 'total')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.reports.products', compact(
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'stockValue',
            'topProducts',
            'lowStockList',
            'products'
        ));
    }

    public function clients()
    {
        $totalClients = Client::query()->count('*');
        $activeClients = Client::where('is_active', '=', true)->count('*');
        $newClients = Client::whereMonth('created_at', '=', Carbon::now()->month)->count('*');
        $totalRevenue = Order::where('status', '=', 'delivered')->sum('total');

        $topClients = Client::select('clients.*', DB::raw('COUNT(orders.id) as orders_count, SUM(orders.total) as total_spent'))
            ->join('orders', 'clients.id', '=', 'orders.client_id', 'inner', false)
            ->where('orders.status', '=', 'delivered')
            ->groupBy('clients.id')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get();

        $clientTypes = Client::select('client_type', DB::raw('COUNT(*) as count'))
            ->groupBy('client_type')
            ->get();

        $clientTypeLabels = $clientTypes->pluck('client_type')->map(function ($type) {
            return ucfirst($type);
        })->toArray();
        $clientTypeData = $clientTypes->pluck('count')->toArray();

        $clients = Client::withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->where('status', 'delivered');
            }], 'total')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.reports.clients', compact(
            'totalClients',
            'activeClients',
            'newClients',
            'totalRevenue',
            'topClients',
            'clientTypeLabels',
            'clientTypeData',
            'clients'
        ));
    }

    public function financial()
    {
        $totalRevenue = Order::where('status', '=', 'delivered')->sum('total');

        // Calcul des dépenses (exemple)
        $shippingCosts = Order::sum('shipping_cost');
        $taxCosts = Order::sum('tax');
        $storageCosts = $this->calculateStorageCosts();

        $totalExpenses = $shippingCosts + $taxCosts + $storageCosts;
        $netProfit = $totalRevenue - $totalExpenses;

        $salesPercentage = $totalRevenue > 0 ? 100 : 0;
        $shippingPercentage = $totalRevenue > 0 ? ($shippingCosts / $totalRevenue) * 100 : 0;
        $storagePercentage = $totalRevenue > 0 ? ($storageCosts / $totalRevenue) * 100 : 0;
        $taxPercentage = $totalRevenue > 0 ? ($taxCosts / $totalRevenue) * 100 : 0;

        // Données des graphiques (12 derniers mois)
        $revenueData = Order::where('status', '=', 'delivered')
            ->whereYear('created_at', '=', Carbon::now()->year)
            ->selectRaw('EXTRACT(MONTH FROM created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $revenueLabels = $revenueData->map(function ($d) {
            return Carbon::create()->month($d->month)->format('M');
        })->toArray();
        $revenueValues = $revenueData->pluck('total')->toArray();

        $expensesLabels = ['Livraison', 'Stock', 'Taxes'];
        $expensesData = [$shippingCosts, $storageCosts, $taxCosts];

        return view('admin.reports.financial', compact(
            'totalRevenue',
            'totalExpenses',
            'netProfit',
            'salesPercentage',
            'shippingPercentage',
            'storagePercentage',
            'taxPercentage',
            'revenueLabels',
            'revenueValues',
            'expensesLabels',
            'expensesData'
        ));
    }

    private function calculateConversionRate()
    {
        $totalVisitors = 1000; // À remplacer par des données réelles
        $totalOrders = Order::query()->count('*');
        return $totalVisitors > 0 ? ($totalOrders / $totalVisitors) * 100 : 0;
    }

    private function calculateStorageCosts()
    {
        // Exemple de calcul des coûts de stock
        $totalProducts = Product::query()->count('*');
        $totalStockValue = Product::sum(DB::raw('stock_quantity * purchase_price'));
        return $totalStockValue * 0.05; // 5% du stock
    }

    private function getSalesDetail()
    {
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

$orders = Order::whereBetween('created_at', [$start, $end])->get();
                $delivered = $orders->where('status', '=', 'delivered');

            $revenue = $delivered->sum('total');
            $count = $orders->count();
            $average = $count > 0 ? $revenue / $count : 0;

            $growth = 0;
            if ($i > 0) {
                $prevMonth = Carbon::now()->subMonths($i + 1);
                $prevStart = $prevMonth->copy()->startOfMonth();
                $prevEnd = $prevMonth->copy()->endOfMonth();
                $prevRevenue = Order::whereBetween('created_at', [$prevStart, $prevEnd])
                    ->where('status', '=', 'delivered')
                    ->sum('total');
                $growth = $prevRevenue > 0 ? (($revenue - $prevRevenue) / $prevRevenue) * 100 : 0;
            }

            $data[] = [
                'period' => $month->format('M Y'),
                'orders' => $count,
                'revenue' => $revenue,
                'average' => $average,
                'growth' => $growth
            ];
        }

        return array_reverse($data);
    }

    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::query()->count('*'),
            'total_revenue' => Order::where('status', '=', 'delivered')->sum('total'),
            'total_products' => Product::query()->count('*'),
            'total_clients' => Client::query()->count('*'),
        ];

        $recentOrders = Order::with(['client'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.dashboard', compact('stats', 'recentOrders'));
    }
}
