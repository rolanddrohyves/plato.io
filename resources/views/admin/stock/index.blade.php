@extends('admin.layouts.app')

@section('title', 'Gestion du stock - Platô.io')
@section('header', 'Gestion du stock')

@section('content')
<!-- Statistiques -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total produits</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] ?? 0 }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-boxes text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Valeur du stock</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_value'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Stock faible</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['low_stock'] ?? 0 }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Mouvements</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_movements'] ?? 0 }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-history text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alertes stock faible -->
@if(($stats['low_stock'] ?? 0) > 0)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>⚠️ Alerte stock :</strong> 
                    {{ $stats['low_stock'] }} produit(s) sont en stock faible.
                    <a href="{{ route('admin.stock.low') }}" class="font-medium underline hover:text-yellow-900">
                        Voir la liste
                    </a>
                </p>
            </div>
        </div>
    </div>
@endif

<!-- Liste des produits -->
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">État du stock</h3>
            <p class="text-sm text-gray-500">Suivez en temps réel l'état de votre stock</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.stock.movements') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fas fa-history mr-2"></i> Historique
            </a>
            <a href="{{ route('admin.stock.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-file-export mr-2"></i> Exporter
            </a>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Filtres -->
        <div class="mb-4">
            <form method="GET" class="flex flex-wrap gap-3">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Rechercher un produit..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div>
                    <select name="stock_status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Tous les stocks</option>
                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>En stock</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Stock faible</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Rupture</option>
                        <option value="overstock" {{ request('stock_status') == 'overstock' ? 'selected' : '' }}>Surabondant</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('admin.stock.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-1"></i> Réinitialiser
                </a>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stock actuel</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Seuil min</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $product)
                        @php
                            $status = $product->stock_status;
                            $statusColors = [
                                'in_stock' => 'bg-green-100 text-green-800',
                                'low_stock' => 'bg-yellow-100 text-yellow-800',
                                'out_of_stock' => 'bg-red-100 text-red-800',
                                'overstock' => 'bg-blue-100 text-blue-800'
                            ];
                            $statusLabels = [
                                'in_stock' => 'En stock',
                                'low_stock' => 'Stock faible',
                                'out_of_stock' => 'Rupture',
                                'overstock' => 'Surabondant'
                            ];
                        @endphp
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-10 h-10 rounded object-cover mr-3">
                                    @else
                                        <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center mr-3">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->category->name ?? 'Sans catégorie' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-sm font-mono text-gray-600">{{ $product->sku }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-sm font-semibold 
                                    {{ $status === 'low_stock' || $status === 'out_of_stock' ? 'text-red-600' : 'text-gray-800' }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $product->min_stock_threshold }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabels[$status] ?? $status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">
                                {{ number_format($product->purchase_price * $product->stock_quantity, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openStockModal({{ $product->id }})" 
                                            class="text-indigo-600 hover:text-indigo-800 transition" 
                                            title="Mettre à jour le stock">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="{{ route('admin.stock.product-history', $product->id) }}" 
                                       class="text-blue-600 hover:text-blue-800 transition" 
                                       title="Historique"
                                       onclick="event.preventDefault(); viewHistory({{ $product->id }})">
                                        <i class="fas fa-history"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-warehouse text-5xl block mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium text-gray-600">Aucun produit en stock</p>
                                <p class="text-sm text-gray-400 mt-1">Ajoutez des produits pour commencer à gérer votre stock</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($products) && method_exists($products, 'links'))
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Mise à jour Stock -->
<div id="stockModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Mettre à jour le stock</h3>
            <button onclick="closeStockModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="stockForm" method="POST" action="{{ route('admin.stock.movement') }}">
            @csrf
            <input type="hidden" name="product_id" id="stockProductId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Produit</label>
                <p id="productName" class="text-sm font-semibold text-gray-900"></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantité actuelle</label>
                <p id="currentStock" class="text-2xl font-bold text-gray-800"></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Type d'opération</label>
                <select name="type" id="stockType" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="toggleStockFields()">
                    <option value="add">Ajouter</option>
                    <option value="remove">Retirer</option>
                    <option value="adjust">Ajuster</option>
                </select>
            </div>
            
            <div class="mb-4" id="quantityField">
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantité</label>
                <input type="number" 
                       name="quantity" 
                       id="stockQuantity" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                       min="1" 
                       required>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" 
                          rows="2" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                          placeholder="Raison de la mise à jour..."></textarea>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeStockModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Annuler
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-save mr-2"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Historique -->
<div id="historyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Historique du stock</h3>
            <button onclick="closeHistoryModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="historyContent" class="overflow-x-auto">
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-spinner fa-spin text-2xl"></i>
                <p class="mt-2">Chargement de l'historique...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Stock Modal
    function openStockModal(productId) {
        // Récupérer les informations du produit
        fetch(`/admin/stock/product/${productId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('stockProductId').value = productId;
                document.getElementById('productName').textContent = data.product.name;
                document.getElementById('currentStock').textContent = data.stock_quantity;
                document.getElementById('stockModal').classList.remove('hidden');
                document.getElementById('stockForm').reset();
                toggleStockFields();
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors du chargement des informations du produit');
            });
    }
    
    function closeStockModal() {
        document.getElementById('stockModal').classList.add('hidden');
        document.getElementById('stockForm').reset();
    }
    
    function toggleStockFields() {
        const type = document.getElementById('stockType').value;
        const quantityInput = document.getElementById('stockQuantity');
        
        if (type === 'adjust') {
            quantityInput.placeholder = 'Nouvelle quantité';
            quantityInput.min = '0';
        } else if (type === 'add') {
            quantityInput.placeholder = 'Quantité à ajouter';
            quantityInput.min = '1';
        } else {
            quantityInput.placeholder = 'Quantité à retirer';
            quantityInput.min = '1';
        }
    }
    
    // Fermer le modal en cliquant à l'extérieur
    document.getElementById('stockModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStockModal();
        }
    });
    
    // History Modal
    function viewHistory(productId) {
        document.getElementById('historyModal').classList.remove('hidden');
        document.getElementById('historyContent').innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-spinner fa-spin text-2xl"></i>
                <p class="mt-2">Chargement de l'historique...</p>
            </div>
        `;
        
        fetch(`/admin/stock/product/${productId}`)
            .then(response => response.json())
            .then(data => {
                let html = `
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700">Produit: <span class="font-semibold text-gray-900">${data.product.name}</span></p>
                        <p class="text-sm text-gray-600">SKU: ${data.product.sku}</p>
                        <p class="text-sm text-gray-600">Stock actuel: <span class="font-bold text-indigo-600">${data.stock_quantity}</span></p>
                    </div>
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ancien</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nouveau</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                if (data.movements && data.movements.length > 0) {
                    data.movements.forEach(movement => {
                        const typeColors = {
                            'add': 'bg-green-100 text-green-800',
                            'remove': 'bg-red-100 text-red-800',
                            'adjust': 'bg-blue-100 text-blue-800',
                            'initial': 'bg-gray-100 text-gray-600'
                        };
                        const typeLabels = {
                            'add': 'Ajout',
                            'remove': 'Retrait',
                            'adjust': 'Ajustement',
                            'initial': 'Initial'
                        };
                        
                        html += `
                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-600">${new Date(movement.created_at).toLocaleString('fr-FR')}</td>
                                <td class="px-4 py-2 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium ${typeColors[movement.type] || 'bg-gray-100 text-gray-600'}">
                                        ${typeLabels[movement.type] || movement.type}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="text-sm font-semibold ${movement.quantity > 0 ? 'text-green-600' : 'text-red-600'}">
                                        ${movement.quantity > 0 ? '+' : ''}${movement.quantity}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center text-sm text-gray-600">${movement.old_quantity}</td>
                                <td class="px-4 py-2 text-center text-sm font-semibold text-gray-800">${movement.new_quantity}</td>
                                <td class="px-4 py-2 text-sm text-gray-600">${movement.user?.name || 'N/A'}</td>
                                <td class="px-4 py-2 text-sm text-gray-600">${movement.notes || '-'}</td>
                            </tr>
                        `;
                    });
                } else {
                    html += `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-info-circle text-2xl block mb-2"></i>
                                Aucun mouvement de stock pour ce produit
                            </td>
                        </tr>
                    `;
                }
                
                html += `
                        </tbody>
                    </table>
                `;
                
                document.getElementById('historyContent').innerHTML = html;
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('historyContent').innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-circle text-2xl block mb-2"></i>
                        Erreur lors du chargement de l'historique
                    </div>
                `;
            });
    }
    
    function closeHistoryModal() {
        document.getElementById('historyModal').classList.add('hidden');
    }
    
    document.getElementById('historyModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeHistoryModal();
        }
    });
</script>
@endpush
@endsection