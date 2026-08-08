@extends('front.layouts.app')

@section('title', 'Validation de commande - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Validation de la commande</h1>
    
    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        
        <!-- Informations de livraison -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Informations de livraison</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name', $client->first_name ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('first_name') border-red-500 @enderror"
                               required>
                        @error('first_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name', $client->last_name ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('last_name') border-red-500 @enderror"
                               required>
                        @error('last_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('email') border-red-500 @enderror"
                               required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                               required>
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse <span class="text-red-500">*</span></label>
                        <input type="text" name="address" value="{{ old('address') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('address') border-red-500 @enderror"
                               required>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ville <span class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('city') border-red-500 @enderror"
                               required>
                        @error('city')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code postal</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pays <span class="text-red-500">*</span></label>
                        <input type="text" name="country" value="{{ old('country', 'Côte d\'Ivoire') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('country') border-red-500 @enderror"
                               required>
                        @error('country')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes de commande</label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                              placeholder="Informations supplémentaires...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
        
        <!-- Résumé -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Résumé de la commande</h3>
                
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Sous-total</span>
                        <span class="font-medium">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Livraison</span>
                        <span class="font-medium">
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
                            <span>{{ number_format($total + ($total * 0.18) + $shipping, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Méthode de paiement <span class="text-red-500">*</span></label>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-indigo-300 transition cursor-pointer">
                            <input type="radio" name="payment_method" value="cash" checked class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-money-bill-wave mr-2 text-green-600"></i> Espèces
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-indigo-300 transition cursor-pointer">
                            <input type="radio" name="payment_method" value="mobile_money" class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-mobile-alt mr-2 text-orange-600"></i> Mobile Money
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-indigo-300 transition cursor-pointer">
                            <input type="radio" name="payment_method" value="card" class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-credit-card mr-2 text-blue-600"></i> Carte bancaire
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-indigo-300 transition cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" class="text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-university mr-2 text-purple-600"></i> Virement bancaire
                            </span>
                        </label>
                    </div>
                    @error('payment_method')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold mt-4">
                    <i class="fas fa-check mr-2"></i> Confirmer la commande
                </button>
                
                <p class="text-xs text-gray-500 text-center mt-3">
                    <i class="fas fa-lock mr-1"></i> Paiement sécurisé
                </p>
            </div>
        </div>
    </form>
</div>
@endsection