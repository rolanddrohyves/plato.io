@extends('admin.layouts.app')

@section('title', $product->name ?? 'Produit')
@section('header', 'Détails du produit')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
	<div class="flex items-start justify-between mb-6">
		<div>
			<h2 class="text-2xl font-semibold text-gray-800">{{ $product->name }}</h2>
			<p class="text-sm text-gray-500 mt-1">SKU: {{ $product->sku }} &middot; {{ $product->brand ?? '' }}</p>
		</div>
		<div class="flex items-center gap-3">
			<a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
				<i class="fas fa-edit"></i> Modifier
			</a>
			<form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
				@csrf
				@method('DELETE')
				<button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
					<i class="fas fa-trash"></i> Supprimer
				</button>
			</form>
		</div>
	</div>

	<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
		<div class="col-span-1">
			<div class="border p-4 rounded">
					@if($product->image)
					<img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-64 object-contain">
				@else
					<div class="w-full h-64 bg-gray-100 flex items-center justify-center text-gray-400">Aucune image</div>
				@endif
			</div>
		</div>

		<div class="lg:col-span-2">
			<div class="space-y-4">
				<div class="bg-gray-50 p-4 rounded">
					<h4 class="font-semibold text-gray-700">Prix</h4>
					<p class="text-lg text-gray-900">{{ number_format($product->selling_price ?? 0, 2) }} €</p>
				</div>

				<div class="bg-gray-50 p-4 rounded">
					<h4 class="font-semibold text-gray-700">Description</h4>
					<p class="text-gray-700">{{ $product->description }}</p>
				</div>

				<div class="grid grid-cols-2 gap-4">
					<div class="bg-gray-50 p-4 rounded">
						<h5 class="font-semibold text-gray-700">Stock</h5>
						<p>{{ $product->stock_quantity }} en stock</p>
					</div>
					<div class="bg-gray-50 p-4 rounded">
						<h5 class="font-semibold text-gray-700">Vues / Ventes</h5>
						<p>{{ $product->views_count }} vues · {{ $product->sales_count }} ventes</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

