@extends('admin.layouts.app')

@section('content')
    <h1>Modifier le client</h1>
    <form method="POST" action="{{ route('admin.clients.update', $client) }}">
        @csrf
        @method('PUT')
        <label>Prénom</label>
        <input name="first_name" value="{{ $client->first_name }}">
        <label>Nom</label>
        <input name="last_name" value="{{ $client->last_name }}">
        <button type="submit">Enregistrer</button>
    </form>
@endsection
