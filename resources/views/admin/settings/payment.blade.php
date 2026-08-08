@extends('admin.layouts.app')

@section('header','Paramètres de paiement')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Méthodes de paiement</h3>
    <form action="{{ route('admin.settings.payment.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Stripe Key</label>
                <input type="text" name="stripe_key" value="{{ $settings['stripe_key'] ?? '' }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Stripe Secret</label>
                <input type="text" name="stripe_secret" value="{{ $settings['stripe_secret'] ?? '' }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Enregistrer</button>
            </div>
        </div>
    </form>
</div>
@endsection
