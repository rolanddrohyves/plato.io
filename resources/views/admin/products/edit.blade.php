@extends('admin.layouts.app')

@section('title', 'Modifier le produit - ' . ($product->name ?? 'Produit'))
@section('header', 'Modifier le produit')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
	<div class="p-6 border-b border-gray-200">
		<h3 class="text-lg font-semibold text-gray-800">Modifier le produit</h3>
		<p class="text-sm text-gray-500">Mettez à jour les informations du produit</p>
	</div>
    
	<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
		@csrf
		@method('PUT')
        
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
			<!-- Informations générales -->
			<div class="lg:col-span-2">
				<h4 class="text-md font-semibold text-gray-700 mb-4">Informations générales</h4>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Nom du produit <span class="text-red-500">*</span></label>
						<input type="text" name="name" value="{{ old('name', $product->name) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror"
							   required>
						@error('name')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Catégorie <span class="text-red-500">*</span></label>
						<select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('category_id') border-red-500 @enderror" required>
							<option value="">Sélectionner une catégorie</option>
							@foreach($categories ?? [] as $category)
								<option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
									{{ $category->name }}
								</option>
							@endforeach
						</select>
						@error('category_id')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Marque</label>
						<input type="text" name="brand" value="{{ old('brand', $product->brand) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Modèle</label>
						<input type="text" name="model" value="{{ old('model', $product->model) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
					</div>
				</div>
			</div>
            
			<!-- Description -->
			<div class="lg:col-span-2">
				<label class="block text-sm font-medium text-gray-700 mb-2">Description courte</label>
				<input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" 
					   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
					   placeholder="Brève description du produit">
                
				<label class="block text-sm font-medium text-gray-700 mt-4 mb-2">Description complète</label>
				<textarea name="description" rows="5" 
						  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror"
						  required>{{ old('description', $product->description) }}</textarea>
				@error('description')
					<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
				@enderror
			</div>
            
			<!-- Prix et stock -->
			<div>
				<h4 class="text-md font-semibold text-gray-700 mb-4">Prix</h4>
				<div class="space-y-4">
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Prix d'achat <span class="text-red-500">*</span></label>
						<input type="number" name="purchase_price" step="0.01" value="{{ old('purchase_price', $product->purchase_price) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('purchase_price') border-red-500 @enderror"
							   required>
						@error('purchase_price')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Prix de vente <span class="text-red-500">*</span></label>
						<input type="number" name="selling_price" step="0.01" value="{{ old('selling_price', $product->selling_price) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('selling_price') border-red-500 @enderror"
							   required>
						@error('selling_price')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Prix de gros</label>
						<input type="number" name="wholesale_price" step="0.01" value="{{ old('wholesale_price', $product->wholesale_price) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
					</div>
				</div>
			</div>
            
			<div>
				<h4 class="text-md font-semibold text-gray-700 mb-4">Stock</h4>
				<div class="space-y-4">
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Quantité en stock <span class="text-red-500">*</span></label>
						<input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('stock_quantity') border-red-500 @enderror"
							   required>
						@error('stock_quantity')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Seuil d'alerte <span class="text-red-500">*</span></label>
						<input type="number" name="min_stock_threshold" value="{{ old('min_stock_threshold', $product->min_stock_threshold) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('min_stock_threshold') border-red-500 @enderror"
							   required>
						@error('min_stock_threshold')
							<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
						@enderror
					</div>
                    
					<div>
						<label class="block text-sm font-medium text-gray-700 mb-2">Garantie (mois)</label>
						<input type="number" name="warranty_months" value="{{ old('warranty_months', $product->warranty_months) }}" 
							   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
					</div>
				</div>
			</div>
            
			<!-- Image -->
			<div class="lg:col-span-2">
				<h4 class="text-md font-semibold text-gray-700 mb-4">Image</h4>
				<div>
					@if($product->image)
						<div class="mb-4">
							<img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-40 object-contain">
						</div>
					@endif
					<label class="block text-sm font-medium text-gray-700 mb-2">Image du produit</label>
					<input type="file" name="image" accept="image/*" 
						   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
					<p class="text-xs text-gray-500 mt-1">Formats acceptés : JPG, PNG, GIF (max 2MB)</p>
				</div>
			</div>
            
			<!-- Options -->
			<div class="lg:col-span-2">
				<h4 class="text-md font-semibold text-gray-700 mb-4">Options</h4>
				<div class="flex flex-wrap gap-6">
					<label class="flex items-center">
						<input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
						<span class="ml-2 text-sm text-gray-700">Actif</span>
					</label>
                    
					<label class="flex items-center">
						<input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
						<span class="ml-2 text-sm text-gray-700">En vedette</span>
					</label>
                    
					<label class="flex items-center">
						<input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
						<span class="ml-2 text-sm text-gray-700">Meilleure vente</span>
					</label>
                    
					<label class="flex items-center">
						<input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
						<span class="ml-2 text-sm text-gray-700">Nouveau</span>
					</label>
				</div>
			</div>
		</div>
        
		<!-- Boutons -->
		<div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
			<a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
				Annuler
			</a>
			<button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
				<i class="fas fa-save mr-2"></i> Enregistrer
			</button>
		</div>
	</form>
</div>
@endsection

