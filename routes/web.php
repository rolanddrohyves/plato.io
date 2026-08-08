<?php

use App\Http\Controllers\Admin\{
    DashboardController,
    ProductController as AdminProductController,
    CategoryController as AdminCategoryController,
    OrderController as AdminOrderController,
    ClientController as AdminClientController,
    SupplierController as AdminSupplierController,
    StockController as AdminStockController,
    ReportController as AdminReportController,
    SettingsController as AdminSettingsController
};
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ShopController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ========== PAGE D'ACCUEIL ==========
Route::get('/', [HomeController::class, 'index'])->name('home');

// ========== AUTHENTIFICATION ==========
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->with('error', 'Email ou mot de passe incorrect');
})->name('login.post');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
        'phone' => 'nullable|string|max:20',
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'phone' => $validated['phone'] ?? null,
        'role' => 'client',
        'status' => 'active',
    ]);

    Auth::login($user);

    // Créer un profil client associé
    \App\Models\Client::create([
        'user_id' => $user->id,
        'first_name' => $user->name,
        'last_name' => '',
        'email' => $user->email,
        'phone' => $user->phone,
    ]);

    return redirect('/admin')->with('success', 'Inscription réussie !');
})->name('register.post');

Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ========== PROFIL UTILISATEUR ==========
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});

// ========== BOUTIQUE (E-COMMERCE) ==========
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/category/{slug}', [ShopController::class, 'category'])->name('category');
    Route::get('/product/{slug}', [ShopController::class, 'show'])->name('show');
    Route::get('/search', [ShopController::class, 'search'])->name('search');
});

// ========== PANIER ==========
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add');
    Route::put('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

// ========== CHECKOUT ==========
Route::prefix('checkout')->name('checkout.')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/process', [CheckoutController::class, 'process'])->name('process');
    Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
    Route::get('/cancel', [CheckoutController::class, 'cancel'])->name('cancel');
});

// ========== ADMINISTRATION ==========
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // ===== DASHBOARD =====
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
    Route::get('/stats', [DashboardController::class, 'stats'])->name('stats');

    // ===== GESTION DES PRODUITS =====
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{product}', [AdminProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');

        // Actions spécifiques
        Route::post('/{product}/stock', [AdminProductController::class, 'updateStock'])->name('update-stock');
        Route::patch('/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/export/csv', [AdminProductController::class, 'exportCsv'])->name('export');
        Route::post('/import', [AdminProductController::class, 'import'])->name('import');
        Route::get('/search', [AdminProductController::class, 'search'])->name('search');
    });

    // ===== GESTION DES CATÉGORIES =====
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
    });

    // ===== GESTION DES COMMANDES =====
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
        Route::put('/{order}', [AdminOrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [AdminOrderController::class, 'destroy'])->name('destroy');

        // Actions spécifiques
        Route::post('/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('update-status');
        Route::get('/{order}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('invoice');
        Route::post('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/return', [AdminOrderController::class, 'return'])->name('return');
        Route::get('/status/{status}', [AdminOrderController::class, 'byStatus'])->name('by-status');
        Route::get('/export/csv', [AdminOrderController::class, 'export'])->name('export');
    });

    // ===== GESTION DES CLIENTS =====
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [AdminClientController::class, 'index'])->name('index');
        Route::get('/{client}', [AdminClientController::class, 'show'])->name('show');
        Route::get('/{client}/edit', [AdminClientController::class, 'edit'])->name('edit');
        Route::put('/{client}', [AdminClientController::class, 'update'])->name('update');
        Route::delete('/{client}', [AdminClientController::class, 'destroy'])->name('destroy');

        // Actions spécifiques
        Route::get('/{client}/orders', [AdminClientController::class, 'orders'])->name('orders');
        Route::post('/{client}/loyalty', [AdminClientController::class, 'addLoyaltyPoints'])->name('loyalty');
        Route::get('/search', [AdminClientController::class, 'search'])->name('search');
        Route::get('/export/csv', [AdminClientController::class, 'export'])->name('export');
    });

    // ===== GESTION DES FOURNISSEURS =====
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::get('/', [AdminSupplierController::class, 'index'])->name('index');
        Route::get('/create', [AdminSupplierController::class, 'create'])->name('create');
        Route::post('/', [AdminSupplierController::class, 'store'])->name('store');
        Route::get('/{supplier}', [AdminSupplierController::class, 'show'])->name('show');
        Route::get('/{supplier}/edit', [AdminSupplierController::class, 'edit'])->name('edit');
        Route::put('/{supplier}', [AdminSupplierController::class, 'update'])->name('update');
        Route::delete('/{supplier}', [AdminSupplierController::class, 'destroy'])->name('destroy');

        // Actions spécifiques
        Route::get('/export/csv', [AdminSupplierController::class, 'export'])->name('export');
        Route::get('/search', [AdminSupplierController::class, 'search'])->name('search');
        Route::post('/{supplier}/toggle-status', [AdminSupplierController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{supplier}/products', [AdminSupplierController::class, 'products'])->name('products');
    });

    // ===== GESTION DU STOCK =====
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [AdminStockController::class, 'index'])->name('index');
        Route::get('/movements', [AdminStockController::class, 'movements'])->name('movements');
        Route::get('/low', [AdminStockController::class, 'lowStock'])->name('low');
        Route::post('/movement', [AdminStockController::class, 'movement'])->name('movement');
        Route::get('/product/{product}/history', [AdminStockController::class, 'productHistory'])->name('product-history');
        Route::get('/export/csv', [AdminStockController::class, 'export'])->name('export');
        Route::get('/alerts', [AdminStockController::class, 'alerts'])->name('alerts');
    });

    // ===== RAPPORTS =====
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [AdminReportController::class, 'sales'])->name('sales');
        Route::get('/products', [AdminReportController::class, 'products'])->name('products');
        Route::get('/clients', [AdminReportController::class, 'clients'])->name('clients');
        Route::get('/financial', [AdminReportController::class, 'financial'])->name('financial');
        Route::get('/pdf', [AdminReportController::class, 'generatePdf'])->name('pdf');
        Route::get('/excel', [AdminReportController::class, 'exportExcel'])->name('excel');
        Route::get('/dashboard', [AdminReportController::class, 'dashboard'])->name('dashboard');
    });

    // ===== PARAMÈTRES =====
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminSettingsController::class, 'index'])->name('index');
        Route::put('/', [AdminSettingsController::class, 'update'])->name('update');
        // pages for payment / shipping
        Route::get('/payment', [AdminSettingsController::class, 'payment'])->name('payment');
        Route::get('/shipping', [AdminSettingsController::class, 'shipping'])->name('shipping');
        // update endpoints
        Route::put('/payment', [AdminSettingsController::class, 'updatePayment'])->name('payment.update');
        Route::put('/shipping', [AdminSettingsController::class, 'updateShipping'])->name('shipping.update');
        Route::put('/notifications', [AdminSettingsController::class, 'updateNotifications'])->name('notifications');
    });
});

// ========== PAGE 404 ==========
Route::fallback(function () {
    return view('errors.404');
});
