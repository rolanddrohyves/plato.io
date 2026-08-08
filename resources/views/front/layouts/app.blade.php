<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Platô.io - Vente de matériels informatiques')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js - chargement standard sans defer pour être disponible immédiatement -->
    <script src="https://unpkg.com/alpinejs@3.14.1/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .transition-all { transition: all 0.3s ease; }
        .cart-badge { position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; display: flex; align-items: center; justify-content: center; }
        [x-cloak] { display: none !important; }
        
        /* Amélioration du menu utilisateur */
        .user-menu-dropdown {
            min-width: 200px;
        }
        .user-menu-dropdown a, .user-menu-dropdown button {
            transition: background-color 0.2s ease;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                    <i class="fas fa-laptop mr-2"></i>Platô.io
                </a>
                
                <!-- Recherche -->
                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <form action="{{ route('shop.search') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" 
                                   name="q" 
                                   placeholder="Rechercher un produit..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-indigo-600 transition">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="cart-badge" id="cart-badge">{{ session('cart_count', 0) }}</span>
                    </a>
                    
                    @auth
                        <!-- Menu utilisateur avec Alpine.js -->
                        <div x-data="{ open: false }" 
                             class="relative"
                             @click.away="open = false"
                             @mouseenter="open = true"
                             @mouseleave="open = false">
                            
                            <button type="button" 
                                    @click="open = !open" 
                                    class="flex items-center gap-2 text-gray-700 hover:text-indigo-600 transition px-3 py-2 rounded-md hover:bg-gray-50">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold text-sm">
                                    {{ Auth::user()->name[0] ?? 'U' }}
                                </div>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200" 
                                   :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="user-menu-dropdown absolute right-0 top-full mt-1 bg-white rounded-lg shadow-lg border border-gray-100 py-2 z-50"
                                 style="min-width: 200px;">
                                
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                                    <i class="fas fa-cog mr-3 text-gray-400"></i> Administration
                                </a>
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                                    <i class="fas fa-user mr-3 text-gray-400"></i> Mon profil
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">
                                    <i class="fas fa-shopping-bag mr-3 text-gray-400"></i> Mes commandes
                                </a>
                                <hr class="my-1 border-gray-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-3 text-red-400"></i> Deconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 transition">
                            <i class="fas fa-user text-xl"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        
        <!-- Navigation mobile recherche -->
        <div class="md:hidden px-4 pb-4">
            <form action="{{ route('shop.search') }}" method="GET">
                <div class="relative">
                    <input type="text" 
                           name="q" 
                           placeholder="Rechercher..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Platô.io</h3>
                    <p class="text-gray-400 text-sm">Vente de matériels informatiques et technologiques</p>
                    <p class="text-gray-400 text-sm mt-2">
                        <i class="fas fa-phone mr-2"></i> +225 07 08 09 10 11
                    </p>
                    <p class="text-gray-400 text-sm">
                        <i class="fas fa-envelope mr-2"></i> contact@platao.io
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">Boutique</a></li>
                        <li><a href="#" class="hover:text-white transition">Promotions</a></li>
                        <li><a href="#" class="hover:text-white transition">Nouveautes</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Informations</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">A propos</a></li>
                        <li><a href="#" class="hover:text-white transition">Conditions generales</a></li>
                        <li><a href="#" class="hover:text-white transition">Politique de confidentialite</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Suivez-nous</h4>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-400 text-sm">Paiements securises</p>
                        <div class="flex gap-2 mt-2 text-2xl">
                            <i class="fab fa-cc-visa text-gray-400"></i>
                            <i class="fab fa-cc-mastercard text-gray-400"></i>
                            <i class="fas fa-mobile-alt text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2026 Platô.io - Tous droits reserves</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <script>
        // Mettre a jour le badge du panier
        function updateCartBadge(count) {
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            }
        }

        // Ajouter au panier
        function addToCart(productId) {
            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartBadge(data.cart_count);
                    alertify.success(data.message);
                } else {
                    alertify.error(data.message);
                }
            })
            .catch(error => {
                alertify.error('Erreur lors de l\'ajout au panier');
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>