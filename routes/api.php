<?php

use App\Http\Controllers\Api\{
    ProductController,
    CategoryController,
    OrderController,
    ClientController,
    StockController,
    DashboardController,
    ReportController
};
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\CartController;
use Illuminate\Support\Facades\Route;

// Routes d'authentification
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('user', [AuthController::class, 'user'])->middleware('auth:sanctum');
    Route::put('profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');
});

// Routes API protégées
Route::middleware('auth:sanctum')->group(function () {

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/charts', [DashboardController::class, 'charts']);
    Route::get('/dashboard/activities', [DashboardController::class, 'activities']);

    // Produits
    Route::apiResource('products', ProductController::class);
    Route::get('products/{id}/stock', [ProductController::class, 'stockHistory']);
    Route::put('products/{id}/stock', [ProductController::class, 'updateStock']);
    Route::get('products/search', [ProductController::class, 'search']);
    Route::get('products/export', [ProductController::class, 'export']);
    Route::post('products/import', [ProductController::class, 'import']);

    // Catégories
    Route::apiResource('categories', CategoryController::class);
    Route::get('categories/{id}/products', [CategoryController::class, 'products']);

    // Commandes
    Route::apiResource('orders', OrderController::class);
    Route::get('orders/status/{status}', [OrderController::class, 'byStatus']);
    Route::put('orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::post('orders/{id}/payment', [OrderController::class, 'processPayment']);
    Route::get('orders/{id}/invoice', [OrderController::class, 'generateInvoice']);
    Route::post('orders/{id}/cancel', [OrderController::class, 'cancelOrder']);
    Route::post('orders/{id}/return', [OrderController::class, 'returnOrder']);

    // Clients
    Route::apiResource('clients', ClientController::class);
    Route::get('clients/{id}/orders', [ClientController::class, 'orders']);
    Route::get('clients/{id}/history', [ClientController::class, 'history']);
    Route::post('clients/{id}/loyalty', [ClientController::class, 'addLoyaltyPoints']);

    // Stock
    Route::get('stock/alerts', [StockController::class, 'alerts']);
    Route::post('stock/movements', [StockController::class, 'movements']);
    Route::get('stock/report', [StockController::class, 'report']);
    Route::get('stock/low', [StockController::class, 'lowStock']);
    Route::get('stock/{id}/history', [StockController::class, 'productHistory']);

    // Rapports
    Route::get('reports/sales', [ReportController::class, 'sales']);
    Route::get('reports/products', [ReportController::class, 'products']);
    Route::get('reports/clients', [ReportController::class, 'clients']);
    Route::get('reports/financial', [ReportController::class, 'financial']);
    Route::get('reports/pdf', [ReportController::class, 'generatePdf']);
    Route::get('reports/excel', [ReportController::class, 'exportExcel']);
});

// Routes publiques (E-commerce)
Route::prefix('shop')->group(function () {
    Route::get('products', [ProductController::class, 'publicIndex']);
    Route::get('products/{slug}', [ProductController::class, 'publicShow']);
    Route::get('categories', [CategoryController::class, 'publicIndex']);
    Route::get('categories/{slug}/products', [CategoryController::class, 'publicProducts']);
    Route::post('cart', [CartController::class, 'add']);
    Route::get('cart', [CartController::class, 'getCart']);
    Route::delete('cart/{id}', [CartController::class, 'remove']);
    Route::put('cart/{id}', [CartController::class, 'update']);
});
