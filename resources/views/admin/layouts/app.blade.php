<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Platô.io - Administration')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js for interactivity (x-data, x-show, etc.) -->
    <script src="https://unpkg.com/alpinejs@3.12.0/dist/cdn.min.js" defer></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Alertify.js pour les notifications -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/alertifyjs/1.13.1/css/alertify.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/alertifyjs/1.13.1/css/themes/default.min.css">
    
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #818cf8;
        }
        .sidebar-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .transition-sidebar {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside 
            x-show="sidebarOpen"
            x-transition:enter="transition ease-in-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            class="w-64 bg-gradient-to-b from-indigo-800 to-indigo-900 text-white flex-shrink-0 overflow-y-auto z-50"
        >
            <!-- Logo -->
            <div class="p-4 border-b border-indigo-700 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold flex items-center">
                        <i class="fas fa-laptop text-indigo-300 mr-2"></i>
                        Platô.io
                    </h1>
                    <p class="text-xs text-indigo-300">Administration</p>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-indigo-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Navigation -->
            <nav x-data="{ openMenu: null }" class="p-4">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-line w-5 text-indigo-300"></i>
                            <span class="ml-3">Tableau de bord</span>
                        </a>
                    </li>
                    
                    <li class="pt-4 mt-4 border-t border-indigo-700">
                        <p class="px-4 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Gestion</p>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'products' ? null : 'products'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            <i class="fas fa-boxes w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Produits</span>
                            <span class="ml-auto flex items-center gap-2">
                                @php
                                    $productCount = 0;
                                    if (class_exists('App\\Models\\Product')) {
                                        $productCount = \App\Models\Product::count();
                                    }
                                @endphp
                                <span class="bg-indigo-600 text-xs px-2 py-1 rounded-full">{{ $productCount }}</span>
                                <i :class="openMenu === 'products' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs text-indigo-200"></i>
                            </span>
                        </button>
                        <div x-show="openMenu === 'products'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.products.index') ? 'bg-indigo-700/30' : '' }}">Liste</a>
                            <a href="{{ route('admin.products.create') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.products.create') ? 'bg-indigo-700/30' : '' }}">Ajouter</a>
                        </div>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'categories' ? null : 'categories'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="fas fa-tags w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Categories</span>
                            <i :class="openMenu === 'categories' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-auto text-xs text-indigo-200"></i>
                        </button>
                        <div x-show="openMenu === 'categories'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.categories.index') ? 'bg-indigo-700/30' : '' }}">Liste</a>
                            <a href="{{ route('admin.categories.create') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.categories.create') ? 'bg-indigo-700/30' : '' }}">Ajouter</a>
                        </div>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'orders' ? null : 'orders'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Commandes</span>
                            <span class="ml-auto flex items-center gap-2">
                                @php
                                    $pendingOrders = 0;
                                    if (class_exists('App\\Models\\Order')) {
                                        $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
                                    }
                                @endphp
                                <span class="bg-red-500 text-xs px-2 py-1 rounded-full {{ $pendingOrders > 0 ? 'animate-pulse' : '' }}">{{ $pendingOrders }}</span>
                                <i :class="openMenu === 'orders' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs text-indigo-200"></i>
                            </span>
                        </button>
                        <div x-show="openMenu === 'orders'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.orders.index') ? 'bg-indigo-700/30' : '' }}">Liste</a>
                        </div>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'clients' ? null : 'clients'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                            <i class="fas fa-users w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Clients</span>
                            <i :class="openMenu === 'clients' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-auto text-xs text-indigo-200"></i>
                        </button>
                        <div x-show="openMenu === 'clients'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.clients.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.clients.index') ? 'bg-indigo-700/30' : '' }}">Liste</a>
                            <a href="{{ route('admin.clients.export') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30">Exporter</a>
                        </div>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'suppliers' ? null : 'suppliers'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                            <i class="fas fa-truck w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Fournisseurs</span>
                            <i :class="openMenu === 'suppliers' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-auto text-xs text-indigo-200"></i>
                        </button>
                        <div x-show="openMenu === 'suppliers'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.suppliers.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.suppliers.index') ? 'bg-indigo-700/30' : '' }}">Liste</a>
                            <a href="{{ route('admin.suppliers.create') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.suppliers.create') ? 'bg-indigo-700/30' : '' }}">Ajouter</a>
                        </div>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'stock' ? null : 'stock'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
                            <i class="fas fa-warehouse w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Stock</span>
                            <span class="ml-auto flex items-center gap-2">
                                @php
                                    $lowStock = 0;
                                    if (class_exists('App\\Models\\Product')) {
                                        $lowStock = \App\Models\Product::whereColumn('stock_quantity', '<=', 'min_stock_threshold')->count();
                                    }
                                @endphp
                                <span class="bg-yellow-500 text-xs px-2 py-1 rounded-full">{{ $lowStock }}</span>
                                <i :class="openMenu === 'stock' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs text-indigo-200"></i>
                            </span>
                        </button>
                        <div x-show="openMenu === 'stock'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.stock.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.stock.index') ? 'bg-indigo-700/30' : '' }}">Resume</a>
                            <a href="{{ route('admin.stock.movements') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.stock.movements') ? 'bg-indigo-700/30' : '' }}">Mouvements</a>
                            <a href="{{ route('admin.stock.low') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.stock.low') ? 'bg-indigo-700/30' : '' }}">Stock faible</a>
                        </div>
                    </li>
                    
                    <li class="pt-4 mt-4 border-t border-indigo-700">
                        <p class="px-4 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Analyses</p>
                    </li>
                    
                    <li>
                        <button type="button" @click="openMenu = openMenu === 'reports' ? null : 'reports'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Rapports</span>
                            <i :class="openMenu === 'reports' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-auto text-xs text-indigo-200"></i>
                        </button>
                        <div x-show="openMenu === 'reports'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.reports.sales') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.reports.sales') ? 'bg-indigo-700/30' : '' }}">Ventes</a>
                            <a href="{{ route('admin.reports.products') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.reports.products') ? 'bg-indigo-700/30' : '' }}">Produits</a>
                            <a href="{{ route('admin.reports.clients') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.reports.clients') ? 'bg-indigo-700/30' : '' }}">Clients</a>
                            <a href="{{ route('admin.reports.financial') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.reports.financial') ? 'bg-indigo-700/30' : '' }}">Financier</a>
                        </div>
                    </li>

                    <li>
                        <button type="button" @click="openMenu = openMenu === 'settings' ? null : 'settings'" class="w-full flex items-center px-4 py-3 rounded-lg transition sidebar-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="fas fa-cog w-5 text-indigo-300"></i>
                            <span class="ml-3 text-left">Parametres</span>
                            <i :class="openMenu === 'settings' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-auto text-xs text-indigo-200"></i>
                        </button>
                        <div x-show="openMenu === 'settings'" x-collapse class="mt-1 pl-10 pr-4 space-y-1">
                            <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.settings.index') ? 'bg-indigo-700/30' : '' }}">General</a>
                            <a href="{{ route('admin.settings.payment') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.settings.payment') ? 'bg-indigo-700/30' : '' }}">Paiement</a>
                            <a href="{{ route('admin.settings.shipping') }}" class="block px-3 py-2 text-sm rounded hover:bg-indigo-700/30 {{ request()->routeIs('admin.settings.shipping') ? 'bg-indigo-700/30' : '' }}">Livraison</a>
                        </div>
                    </li>
                    
                    <li class="pt-4 mt-4 border-t border-indigo-700">
                        <a href="{{ route('home') }}" class="sidebar-item flex items-center px-4 py-3 rounded-lg transition text-indigo-300 hover:text-white">
                            <i class="fas fa-store w-5"></i>
                            <span class="ml-3">Voir la boutique</span>
                        </a>
                    </li>
                    
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="sidebar-item flex items-center px-4 py-3 rounded-lg transition text-red-300 hover:text-red-200 w-full">
                                <i class="fas fa-sign-out-alt w-5"></i>
                                <span class="ml-3">Deconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Overlay mobile -->
        <div 
            x-show="sidebarOpen" 
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
        ></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm z-30">
                <div class="px-4 sm:px-6 py-4 flex justify-between items-center">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="ml-4 text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>
                        </div>
                        
                        <!-- User -->
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold">
                                {{ auth()->user()->name[0] ?? 'A' }}
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->role ?? 'admin' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6">
                <!-- Alertes -->
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button @click="show = false" class="text-green-700 hover:text-green-900">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button @click="show = false" class="text-red-700 hover:text-red-900">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alertifyjs/1.13.1/alertify.min.js"></script>
    
    <script>
        // Confirmation de suppression
        function confirmDelete(formId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                document.getElementById(formId).submit();
            }
        }
        
        // Formatage des nombres
        function formatNumber(number) {
            return new Intl.NumberFormat('fr-FR', {
                style: 'currency',
                currency: 'XOF'
            }).format(number);
        }
    </script>
    
    @stack('scripts')
</body>
</html>