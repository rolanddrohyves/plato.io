@extends('front.layouts.app')

@section('title', 'Commande confirmée - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8 text-center">
        <div class="text-green-500 text-6xl mb-4">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Commande confirmée !</h1>
        <p class="text-gray-600 mb-4">Merci pour votre commande, elle a été enregistrée avec succès.</p>
        
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <p class="text-sm text-gray-500">N° de commande</p>
            <p class="text-xl font-bold text-gray-800">{{ $order->order_number }}</p>
            <p class="text-sm text-gray-500 mt-2">
                Montant total: <span class="font-semibold">{{ number_format($order->total, 0, ',', ' ') }} FCFA</span>
            </p>
            <p class="text-sm text-gray-500">
                Statut: <span class="font-semibold text-yellow-600">En attente de validation</span>
            </p>
        </div>
        
        <div class="space-y-4 text-left">
            <div class="flex items-start">
                <i class="fas fa-envelope text-indigo-600 mt-1 mr-3"></i>
                <div>
                    <p class="font-medium">Email de confirmation</p>
                    <p class="text-sm text-gray-600">Un email de confirmation vous a été envoyé à {{ $order->client->email ?? 'votre email' }}</p>
                </div>
            </div>
            
            <div class="flex items-start">
                <i class="fas fa-clock text-indigo-600 mt-1 mr-3"></i>
                <div>
                    <p class="font-medium">Délai de livraison</p>
                    <p class="text-sm text-gray-600">Votre commande sera traitée sous 24-48h</p>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('shop.index') }}" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold text-center">
                <i class="fas fa-arrow-left mr-2"></i> Continuer les achats
            </a>
            <a href="#" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition text-center">
                <i class="fas fa-file-invoice mr-2"></i> Voir ma commande
            </a>
        </div>
    </div>
</div>
@endsection