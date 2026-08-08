@extends('front.layouts.app')

@section('title', 'Mon profil - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-semibold mb-4">Mon profil</h2>
        @if($user)
            <div class="space-y-2">
                <p><strong>Nom :</strong> {{ $user->name }}</p>
                <p><strong>Email :</strong> {{ $user->email }}</p>
                @if(method_exists($user,'phone') || isset($user->phone))
                    <p><strong>Téléphone :</strong> {{ $user->phone ?? '-' }}</p>
                @endif
            </div>
        @else
            <p>Utilisateur non connecté.</p>
        @endif
    </div>
</div>
@endsection
