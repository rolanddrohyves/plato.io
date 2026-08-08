@extends('front.layouts.app')

@section('title', 'Platô.io - L\'excellence technologique à portée de main')

@section('content')
<style>
    /* Animations personnalisées */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
        50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.6); }
    }
    @keyframes slide-up {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes typewriter {
        from { width: 0; }
        to { width: 100%; }
    }
    @keyframes blink {
        50% { border-color: transparent; }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-pulse-glow { animation: pulse-glow 3s ease-in-out infinite; }
    .animate-slide-up { animation: slide-up 0.8s ease-out forwards; }
    .animate-slide-up-delay-1 { animation-delay: 0.2s; opacity: 0; }
    .animate-slide-up-delay-2 { animation-delay: 0.4s; opacity: 0; }
    .animate-slide-up-delay-3 { animation-delay: 0.6s; opacity: 0; }
    .animate-slide-up-delay-4 { animation-delay: 0.8s; opacity: 0; }
    
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .hero-gradient {
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        position: relative;
        overflow: hidden;
    }
    
    .hero-gradient::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 70% 50%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
        animation: float 20s ease-in-out infinite;
    }
    
    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        overflow: hidden;
        pointer-events: none;
    }
    
    .shape {
        position: absolute;
        border-radius: 50%;
        opacity: 0.05;
    }
    
    .shape-1 {
        width: 300px;
        height: 300px;
        background: #667eea;
        top: -100px;
        right: -100px;
        animation: float 8s ease-in-out infinite;
    }
    
    .shape-2 {
        width: 200px;
        height: 200px;
        background: #764ba2;
        bottom: -50px;
        left: -50px;
        animation: float 10s ease-in-out infinite reverse;
    }
    
    .shape-3 {
        width: 150px;
        height: 150px;
        background: #f093fb;
        top: 50%;
        left: 50%;
        animation: float 12s ease-in-out infinite;
    }
    
    .product-card-premium {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .product-card-premium:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        border-color: rgba(99, 102, 241, 0.3);
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .feature-card:hover .feature-icon {
        transform: rotateY(180deg) scale(1.1);
    }
    
    .category-card {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 60%);
        z-index: 1;
        opacity: 0;
        transition: opacity 0.5s ease;
    }
    
    .category-card:hover::before {
        opacity: 1;
    }
    
    .category-card img {
        transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .category-card:hover img {
        transform: scale(1.1);
    }
    
    .category-content {
        position: absolute;
        bottom: -100px;
        left: 0;
        right: 0;
        padding: 30px;
        z-index: 2;
        transition: bottom 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .category-card:hover .category-content {
        bottom: 0;
    }
    
    .testimonial-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }
    
    .stats-counter {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Scroll progress bar */
    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        z-index: 9999;
        transition: width 0.1s;
    }
</style>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- ============================================================ -->
<!-- HERO SECTION - Moderne et immersif -->
<!-- ============================================================ -->
<section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Contenu gauche -->
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-white/80 text-sm animate-slide-up">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Plus de 1000 produits disponibles
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold text-white leading-tight animate-slide-up animate-slide-up-delay-1">
                    L'avenir de la
                    <span class="gradient-text block">technologie</span>
                    est ici
                </h1>
                
                <p class="text-xl text-white/70 leading-relaxed animate-slide-up animate-slide-up-delay-2">
                    Découvrez une expérience d'achat unique pour vos équipements informatiques 
                    et technologiques. Innovation, qualité et performance.
                </p>
                
                <div class="flex flex-wrap gap-4 animate-slide-up animate-slide-up-delay-3">
                    <a href="{{ route('shop.index') }}" 
                       class="group relative inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-full font-semibold hover:shadow-lg hover:shadow-indigo-500/25 transition-all duration-300 hover:scale-105">
                        <span>Explorer la boutique</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
                        <span class="absolute inset-0 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 opacity-0 group-hover:opacity-100 blur-xl transition-opacity duration-500 -z-10"></span>
                    </a>
                    <a href="#categories" 
                       class="inline-flex items-center gap-2 px-8 py-4 border border-white/20 text-white rounded-full font-semibold hover:bg-white/10 transition-all duration-300">
                        <i class="fas fa-play-circle"></i>
                        Découvrir
                    </a>
                </div>
                
                <!-- Statistiques rapides -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10 animate-slide-up animate-slide-up-delay-4">
                    <div>
                        <div class="text-2xl font-bold text-white">{{ number_format($stats['products'] ?? 0) }}</div>
                        <div class="text-sm text-white/50">Produits</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">{{ number_format($stats['clients'] ?? 0) }}</div>
                        <div class="text-sm text-white/50">Clients</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">98%</div>
                        <div class="text-sm text-white/50">Satisfaction</div>
                    </div>
                </div>
            </div>
            
            <!-- Image droite - Visuel 3D interactif -->
            <div class="relative animate-slide-up animate-slide-up-delay-2">
                <div class="relative animate-float">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full blur-3xl opacity-20 animate-pulse-glow"></div>
                    <img src="{{ asset('images/hero-tech.png') }}" 
                         alt="Technologie" 
                         class="relative w-full max-w-lg mx-auto drop-shadow-2xl"
                         onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&h=600&fit=crop'">
                </div>
                
                <!-- Badge flottant -->
                <div class="absolute -top-4 -right-4 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-xl animate-float" style="animation-delay: -2s;">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center text-white text-xl">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <div class="text-white font-semibold">4.9/5</div>
                            <div class="text-white/50 text-sm">Note moyenne</div>
                        </div>
                    </div>
                </div>
                
                <!-- Badge livraison -->
                <div class="absolute -bottom-4 -left-4 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-xl animate-float" style="animation-delay: -4s;">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center text-white text-xl">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div>
                            <div class="text-white font-semibold">Livraison 24h</div>
                            <div class="text-white/50 text-sm">Gratuite à Abidjan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Wave separator -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 40L60 50C120 60 240 80 360 75C480 70 600 40 720 35C840 30 960 50 1080 55C1200 60 1320 50 1380 45L1440 40V120H0V40Z" fill="#F9FAFB"/>
        </svg>
    </div>
</section>

<!-- ============================================================ -->
<!-- MARQUES PARTENAIRES -->
<!-- ============================================================ -->
<section class="py-12 bg-gray-50 border-y border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
            <div class="text-gray-400 font-semibold text-lg">Marques partenaires</div>
            <div class="flex flex-wrap items-center gap-8 md:gap-12">
                <img src="{{ asset('images/brands/dell.svg') }}" alt="Dell" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
                <img src="{{ asset('images/brands/hp.svg') }}" alt="HP" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
                <img src="{{ asset('images/brands/apple.svg') }}" alt="Apple" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
                <img src="{{ asset('images/brands/lenovo.svg') }}" alt="Lenovo" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
                <img src="{{ asset('images/brands/asus.svg') }}" alt="Asus" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
                <img src="{{ asset('images/brands/msi.svg') }}" alt="MSI" class="h-8 opacity-50 hover:opacity-100 transition" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- CATÉGORIES - Design moderne avec hover effets -->
<!-- ============================================================ -->
<section id="categories" class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-600 rounded-full text-sm font-semibold mb-4">Catégories</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Explorez nos <span class="gradient-text">catégories</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Des milliers de produits soigneusement sélectionnés pour répondre à tous vos besoins technologiques
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
            @forelse($categories ?? [] as $category)
                <a href="{{ route('shop.category', $category->slug) }}" 
                   class="group category-card bg-white shadow-sm hover:shadow-xl transition-all duration-300 rounded-2xl p-6 text-center border border-gray-100 hover:border-indigo-200">
                    <div class="relative z-10">
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl flex items-center justify-center text-3xl text-indigo-600 group-hover:scale-110 transition-transform duration-300 mb-3">
                            <i class="fas fa-{{ $category->icon ?? 'tag' }}"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">
                            {{ $category->name }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">{{ $category->products_count ?? 0 }} produits</p>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>
                </a>
            @empty
                <div class="col-span-full text-center text-gray-500 py-8">Aucune catégorie disponible</div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- PRODUITS EN VEDETTE - Layout premium -->
<!-- ============================================================ -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-between items-end mb-12">
            <div>
                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-600 rounded-full text-sm font-semibold mb-4">Collection</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                    Produits en <span class="gradient-text">vedette</span>
                </h2>
            </div>
            <a href="{{ route('shop.index') }}" class="group inline-flex items-center gap-2 text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">
                Voir tout
                <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts ?? [] as $product)
                <div class="group product-card-premium rounded-2xl overflow-hidden">
                    <div class="relative overflow-hidden">
                        <a href="{{ route('shop.show', $product->slug ?? $product->id) }}">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <i class="fas fa-box text-gray-300 text-5xl"></i>
                                </div>
                            @endif
                        </a>
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            @if($product->is_on_sale && $product->sale_discount_percentage)
                                <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full font-semibold shadow-lg">
                                    -{{ $product->sale_discount_percentage }}%
                                </span>
                            @endif
                            @if($product->is_new)
                                <span class="bg-green-500 text-white text-xs px-3 py-1 rounded-full font-semibold shadow-lg">
                                    Nouveau
                                </span>
                            @endif
                            @if($product->is_best_seller)
                                <span class="bg-yellow-500 text-white text-xs px-3 py-1 rounded-full font-semibold shadow-lg">
                                    <i class="fas fa-crown mr-1"></i> Best-seller
                                </span>
                            @endif
                        </div>
                        
                        <!-- Wishlist button -->
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-white transition-all duration-300 shadow-lg">
                            <i class="far fa-heart"></i>
                        </button>
                        
                        <!-- Quick add -->
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button onclick="addToCart({{ $product->id }})" 
                                    class="w-full bg-white text-gray-900 py-2 rounded-full font-semibold hover:bg-indigo-600 hover:text-white transition-all duration-300">
                                <i class="fas fa-shopping-cart mr-2"></i> Ajouter au panier
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="flex text-yellow-400 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= round($product->average_rating) ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-400">({{ $product->reviews_count ?? 0 }})</span>
                        </div>
                        
                        <a href="{{ route('shop.show', $product->slug ?? $product->id) }}">
                            <h3 class="font-semibold text-gray-800 hover:text-indigo-600 transition-colors line-clamp-2">
                                {{ $product->name }}
                            </h3>
                        </a>
                        
                        @if($product->brand)
                            <p class="text-xs text-gray-400 mt-1">{{ $product->brand }}</p>
                        @endif
                        
                        <div class="mt-3 flex items-center justify-between">
                            <div>
                                @if($product->is_on_sale && $product->sale_discount_percentage)
                                    <span class="text-sm text-gray-400 line-through">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</span>
                                    <span class="text-lg font-bold text-red-600 block">
                                        {{ number_format($product->final_price, 0, ',', ' ') }} FCFA
                                    </span>
                                @else
                                    <span class="text-lg font-bold text-gray-900">
                                        {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                                    </span>
                                @endif
                            </div>
                            
                            @if($product->stock_quantity > 0)
                                <span class="text-xs text-green-500 font-medium">
                                    <i class="fas fa-check-circle mr-1"></i> En stock
                                </span>
                            @else
                                <span class="text-xs text-red-500 font-medium">
                                    <i class="fas fa-times-circle mr-1"></i> Rupture
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-12">
                    <i class="fas fa-boxes text-5xl block mb-4 text-gray-300"></i>
                    <p>Aucun produit en vedette pour le moment</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- STATISTIQUES INTERACTIVES -->
<!-- ============================================================ -->
<section class="py-20 bg-gradient-to-r from-indigo-900 to-purple-900 text-white relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-1/2 h-full bg-gradient-to-r from-indigo-600/20 to-transparent"></div>
        <div class="absolute bottom-0 right-0 w-1/2 h-full bg-gradient-to-l from-purple-600/20 to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div class="group">
                <div class="text-5xl font-bold mb-2 stats-counter" data-count="{{ $stats['products'] ?? 0 }}">0</div>
                <p class="text-indigo-200">Produits disponibles</p>
                <div class="w-12 h-1 bg-indigo-400 mx-auto mt-3 group-hover:w-24 transition-all duration-500"></div>
            </div>
            <div class="group">
                <div class="text-5xl font-bold mb-2 stats-counter" data-count="{{ $stats['clients'] ?? 0 }}">0</div>
                <p class="text-indigo-200">Clients satisfaits</p>
                <div class="w-12 h-1 bg-indigo-400 mx-auto mt-3 group-hover:w-24 transition-all duration-500"></div>
            </div>
            <div class="group">
                <div class="text-5xl font-bold mb-2 stats-counter" data-count="98">0</div>
                <p class="text-indigo-200">% de satisfaction</p>
                <div class="w-12 h-1 bg-indigo-400 mx-auto mt-3 group-hover:w-24 transition-all duration-500"></div>
            </div>
            <div class="group">
                <div class="text-5xl font-bold mb-2 stats-counter" data-count="24">0</div>
                <p class="text-indigo-200">Livraison en 24h</p>
                <div class="w-12 h-1 bg-indigo-400 mx-auto mt-3 group-hover:w-24 transition-all duration-500"></div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- POURQUOI NOUS CHOISIR - Valeurs ajoutées -->
<!-- ============================================================ -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-600 rounded-full text-sm font-semibold mb-4">Pourquoi Platô.io</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Une expérience <span class="gradient-text">unique</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Nous réinventons l'achat de matériel informatique avec des services pensés pour vous
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="feature-card group text-center p-8 bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500">
                <div class="feature-icon group-hover:rotate-180 transition-all duration-500">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Livraison Express</h3>
                <p class="text-gray-500 leading-relaxed">
                    Recevez vos commandes en 24h à Abidjan et en 48h dans toute la Côte d'Ivoire. Livraison gratuite à partir de 100 000 FCFA.
                </p>
            </div>
            
            <div class="feature-card group text-center p-8 bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500">
                <div class="feature-icon group-hover:rotate-180 transition-all duration-500" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Garantie Premium</h3>
                <p class="text-gray-500 leading-relaxed">
                    Tous nos produits bénéficient d'une garantie constructeur de 12 mois minimum avec un SAV réactif et disponible 7j/7.
                </p>
            </div>
            
            <div class="feature-card group text-center p-8 bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500">
                <div class="feature-icon group-hover:rotate-180 transition-all duration-500" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Paiement Flexible</h3>
                <p class="text-gray-500 leading-relaxed">
                    Payez en plusieurs fois sans frais, par Mobile Money, carte bancaire ou virement. Nous nous adaptons à tous les budgets.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- PRODUITS POPULAIRES -->
<!-- ============================================================ -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-between items-end mb-12">
            <div>
                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-600 rounded-full text-sm font-semibold mb-4">Tendances</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                    Nos meilleures <span class="gradient-text">ventes</span>
                </h2>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($bestSellers ?? [] as $product)
                @include('front.partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full text-center text-gray-500 py-12">
                    <i class="fas fa-crown text-5xl block mb-4 text-gray-300"></i>
                    <p>Aucun best-seller pour le moment</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- AVIS CLIENTS - Social proof -->
<!-- ============================================================ -->
<section class="py-20 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-white/10 text-white/80 rounded-full text-sm font-semibold mb-4">Témoignages</span>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                Ce que nos <span class="text-indigo-400">clients</span> disent
            </h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                Ils ont fait confiance à Platô.io et partagent leur expérience
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Témoignage 1 -->
            <div class="testimonial-card rounded-2xl p-8">
                <div class="flex text-yellow-400 mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-300 leading-relaxed mb-6">
                    "J'ai commandé un ordinateur portable et j'ai été livré en moins de 24h. Le service est exceptionnel et le produit est conforme à mes attentes."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-xl font-bold">
                        JM
                    </div>
                    <div>
                        <p class="font-semibold">Jean Marc</p>
                        <p class="text-sm text-gray-400">CEO - Tech Solutions</p>
                    </div>
                </div>
            </div>
            
            <!-- Témoignage 2 -->
            <div class="testimonial-card rounded-2xl p-8">
                <div class="flex text-yellow-400 mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-300 leading-relaxed mb-6">
                    "Très satisfait de mon achat. Le rapport qualité-prix est excellent et le SAV est très réactif. Je recommande vivement Platô.io !"
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-500 to-red-500 flex items-center justify-center text-xl font-bold">
                        EM
                    </div>
                    <div>
                        <p class="font-semibold">Emilie</p>
                        <p class="text-sm text-gray-400">Responsable achats</p>
                    </div>
                </div>
            </div>

            <!-- Témoignage 3 -->
            <div class="testimonial-card rounded-2xl p-8">
                <div class="flex text-yellow-400 mb-4">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="text-gray-300 leading-relaxed mb-6">
                    "La commande a été traitée rapidement, et le support a répondu à toutes mes questions. Une excellente expérience d'achat."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-500 flex items-center justify-center text-xl font-bold">
                        AR
                    </div>
                    <div>
                        <p class="font-semibold">Ariane R.</p>
                        <p class="text-sm text-gray-400">Entrepreneure</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection