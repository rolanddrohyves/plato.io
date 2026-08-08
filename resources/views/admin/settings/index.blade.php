@extends('admin.layouts.app')

@section('title', 'Paramètres - Platô.io')
@section('header', 'Paramètres')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Paramètres généraux</h3>
        <p class="text-sm text-gray-500">Configurez les paramètres de votre boutique</p>
    </div>
    
    <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la boutique</label>
                <input type="text" 
                       name="shop_name" 
                       value="{{ old('shop_name', 'Platô.io') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email de contact</label>
                <input type="email" 
                       name="contact_email" 
                       value="{{ old('contact_email', 'contact@platao.io') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                <input type="text" 
                       name="phone" 
                       value="{{ old('phone', '') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Devise</label>
                <select name="currency" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="XOF" {{ old('currency', 'XOF') == 'XOF' ? 'selected' : '' }}>FCFA (XOF)</option>
                    <option value="EUR" {{ old('currency', 'EUR') == 'EUR' ? 'selected' : '' }}>Euro (EUR)</option>
                    <option value="USD" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>Dollar (USD)</option>
                </select>
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description de la boutique</label>
                <textarea name="shop_description" 
                          rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('shop_description', '') }}</textarea>
            </div>
        </div>
        
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Enregistrer
            </button>
        </div>
    </form>
</div>

<!-- Paramètres de paiement -->
<div class="bg-white rounded-xl shadow-sm mt-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Paramètres de paiement</h3>
        <p class="text-sm text-gray-500">Configurez les méthodes de paiement</p>
    </div>
    
    <form action="{{ route('admin.settings.payment') }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Méthodes de paiement</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="payment_methods[]" value="cash" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Espèces</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="payment_methods[]" value="card"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Carte bancaire</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="payment_methods[]" value="mobile_money" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Mobile Money</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="payment_methods[]" value="bank_transfer"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Virement bancaire</span>
                    </label>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Stripe</label>
                <div class="space-y-2">
                    <input type="text" name="stripe_key" value="{{ old('stripe_key', '') }}" 
                           placeholder="Clé publique Stripe"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <input type="text" name="stripe_secret" value="{{ old('stripe_secret', '') }}" 
                           placeholder="Clé secrète Stripe"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>
        </div>
        
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Enregistrer
            </button>
        </div>
    </form>
</div>

<!-- Paramètres de livraison -->
<div class="bg-white rounded-xl shadow-sm mt-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Paramètres de livraison</h3>
        <p class="text-sm text-gray-500">Configurez les options de livraison</p>
    </div>
    
    <form action="{{ route('admin.settings.shipping') }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Méthodes de livraison</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="shipping_methods[]" value="standard" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Standard</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="shipping_methods[]" value="express"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Express</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="shipping_methods[]" value="same_day"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Livraison le jour même</span>
                    </label>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Frais de livraison</label>
                <div class="space-y-2">
                    <input type="number" name="shipping_cost" value="{{ old('shipping_cost', 5000) }}" 
                           placeholder="Frais de livraison (FCFA)"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <input type="number" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', 100000) }}" 
                           placeholder="Seuil livraison gratuite (FCFA)"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>
        </div>
        
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Enregistrer
            </button>
        </div>
    </form>
</div>

<!-- Paramètres de notifications -->
<div class="bg-white rounded-xl shadow-sm mt-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Paramètres de notifications</h3>
        <p class="text-sm text-gray-500">Configurez les notifications</p>
    </div>
    
    <form action="{{ route('admin.settings.notifications') }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notifications par email</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="order_confirmation" value="1" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Confirmation de commande</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="order_status_update" value="1" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Mise à jour du statut</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="new_order_notification" value="1" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Nouvelle commande (admin)</span>
                    </label>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alertes</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="stock_alert" value="1" checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Stock faible</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="promotional_emails" value="1"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Emails promotionnels</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection