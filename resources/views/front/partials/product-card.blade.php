<div class="bg-white rounded-lg shadow hover:shadow-lg transition-all product-card">
    <a href="{{ route('shop.show', $product->slug ?? $product->id) }}">
        <div class="relative">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-48 object-cover rounded-t-lg">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center rounded-t-lg">
                    <i class="fas fa-box text-gray-400 text-4xl"></i>
                </div>
            @endif
            
            @if($product->is_on_sale && $product->sale_discount_percentage)
                <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                    -{{ $product->sale_discount_percentage }}%
                </span>
            @endif
            
            @if($product->is_new)
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                    Nouveau
                </span>
            @endif
        </div>
    </a>
    
    <div class="p-4">
        <a href="{{ route('shop.show', $product->slug ?? $product->id) }}">
            <h3 class="font-semibold text-gray-800 hover:text-indigo-600 transition line-clamp-2">
                {{ $product->name }}
            </h3>
        </a>
        
        @if($product->brand)
            <p class="text-xs text-gray-500 mt-1">{{ $product->brand }}</p>
        @endif
        
        <div class="mt-2 flex items-center">
            <div class="flex text-yellow-400 text-sm">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star{{ $i <= round($product->average_rating) ? '' : '-o' }}"></i>
                @endfor
            </div>
            <span class="text-xs text-gray-500 ml-1">({{ $product->reviews_count ?? 0 }})</span>
        </div>
        
        <div class="mt-3 flex items-center justify-between">
            <div>
                @if($product->is_on_sale && $product->sale_discount_percentage)
                    <span class="text-sm text-gray-400 line-through">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</span>
                    <span class="text-lg font-bold text-red-600 block">
                        {{ number_format($product->final_price, 0, ',', ' ') }} FCFA
                    </span>
                @else
                    <span class="text-lg font-bold text-gray-800">
                        {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                    </span>
                @endif
            </div>
            
            <button onclick="addToCart({{ $product->id }})" 
                    class="bg-indigo-600 text-white px-3 py-2 rounded-lg hover:bg-indigo-700 transition text-sm">
                <i class="fas fa-shopping-cart"></i>
            </button>
        </div>
        
        @if($product->stock_quantity > 0 && $product->stock_quantity <= $product->min_stock_threshold)
            <p class="text-xs text-yellow-600 mt-1">
                <i class="fas fa-exclamation-triangle mr-1"></i> Stock limité
            </p>
        @endif
    </div>
</div>