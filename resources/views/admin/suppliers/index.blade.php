@extends('admin.layouts.app')

@section('title', 'Gestion des fournisseurs - Platô.io')
@section('header', 'Gestion des fournisseurs')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Liste des fournisseurs</h3>
            <p class="text-sm text-gray-500">Gérez vos fournisseurs et leurs informations</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.suppliers.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-file-export mr-2"></i> Exporter
            </a>
            <a href="{{ route('admin.suppliers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center">
                <i class="fas fa-plus mr-2"></i> Ajouter un fournisseur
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
                           placeholder="Rechercher un fournisseur..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Bloqué</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-search mr-1"></i> Rechercher
                </button>
                <a href="{{ route('admin.suppliers.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-1"></i> Réinitialiser
                </a>
            </form>
        </div>
        
        <!-- Tableau -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entreprise</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Produits</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers ?? [] as $supplier)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $supplier->company_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $supplier->tax_id ?? '' }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $supplier->contact_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $supplier->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $supplier->phone }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $supplier->status === 'active' ? 'bg-green-100 text-green-800' : 
                                       ($supplier->status === 'inactive' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($supplier->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-sm text-gray-600">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $supplier->products_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.suppliers.show', $supplier) }}" 
                                       class="text-blue-600 hover:text-blue-800 transition" 
                                       title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 transition" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(($supplier->products_count ?? 0) == 0)
                                        <button onclick="confirmDelete('delete-form-{{ $supplier->id }}')" 
                                                class="text-red-600 hover:text-red-800 transition" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $supplier->id }}" 
                                              action="{{ route('admin.suppliers.destroy', $supplier) }}" 
                                              method="POST" 
                                              class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @else
                                        <span class="text-gray-400 cursor-not-allowed" title="Impossible de supprimer - Ce fournisseur a des produits">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-truck text-5xl block mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium text-gray-600">Aucun fournisseur</p>
                                <p class="text-sm text-gray-400 mt-1">Commencez par ajouter votre premier fournisseur</p>
                                <a href="{{ route('admin.suppliers.create') }}" 
                                   class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-plus mr-2"></i> Ajouter un fournisseur
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if(isset($suppliers) && method_exists($suppliers, 'links'))
            <div class="mt-4">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Confirmation de suppression
    function confirmDelete(formId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur ? Cette action est irréversible.')) {
            document.getElementById(formId).submit();
        }
    }
</script>
@endpush
@endsection