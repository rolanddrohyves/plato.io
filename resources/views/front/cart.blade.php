@extends('front.layouts.app')

@section('title', 'Panier - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Mon panier</h1>
    
    @if(empty($cart))
        <div class="text-center py-12">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 block mb-4"></i>
            <p class="text-gray-500 text-lg">Votre panier est vide</p>
            <a href="{{ route('shop.index') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-arrow-left mr-2"></i> Continuer les achats
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Liste des produits -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    @foreach($cart as $id => $item)
                        <div class="flex items-center p-4 border-b border-gray-200 cart-item" data-id="{{ $id }}">
                            <div class="w-20 h-20 flex-shrink-0">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" 
                                         alt="{{ $item['name'] }}" 
                                         class="w-full h-full object-cover rounded">
                                @else
                                    <div class="w-full h-full bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-box text-gray-400 text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="flex-1 ml-4">
                                <h3 class="font-semibold text-gray-800">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600">{{ number_format($item['price'], 0, ',', ' ') }} FCFA</p>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button onclick="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})" 
                                            class="px-3 py-1 hover:bg-gray-100 transition">
                                        <i class="fas fa-minus text-sm"></i>
                                    </button>
                                    <span class="px-3 py-1 quantity-display">{{ $item['quantity'] }}</span>
                                    <button onclick="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})" 
                                            class="px-3 py-1 hover:bg-gray-100 transition">
                                        <i class="fas fa-plus text-sm"></i>
                                    </button>
                                </div>
                                
                                <button onclick="removeFromCart({{ $id }})" 
                                        class="text-red-500 hover:text-red-700 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <a href="{{ route('shop.index') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Continuer les achats
                </a>
            </div>
            
            <!-- Résumé -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Résumé de la commande</h3>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-medium" id="subtotal">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Livraison</span>
                            <span class="font-medium" id="shipping">
                                @php
                                    $shipping = $total >= 100000 ? 0 : 5000;
                                @endphp
                                {{ $shipping > 0 ? number_format($shipping, 0, ',', ' ') . ' FCFA' : 'Gratuite' }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>TVA (18%)</span>
                            <span>{{ number_format($total * 0.18, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span id="total">{{ number_format($total + ($total * 0.18) + $shipping, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-indigo-600 text-white text-center px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold mt-4">
                        <i class="fas fa-lock mr-2"></i> Passer la commande
                    </a>
                    
                    <p class="text-xs text-gray-500 text-center mt-3">
                        <i class="fas fa-shield-alt mr-1"></i> Paiement sécurisé
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function updateQuantity(id, quantity) {
        if (quantity < 0) return;
        
        fetch(`/cart/update/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alertify.error(data.message);
            }
        });
    }
    
    function removeFromCart(id) {
        if (!confirm('Voulez-vous retirer ce produit du panier ?')) return;
        
        fetch(`/cart/remove/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alertify.error('Erreur lors de la suppression');
            }
        });
    }
</script>
@endsection