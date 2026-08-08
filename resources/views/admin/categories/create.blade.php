@extends('admin.layouts.app')

@section('title', 'Ajouter une categorie - Platô.io')
@section('header', 'Ajouter une categorie')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Nouvelle categorie</h3>
        <p class="text-sm text-gray-500">Creez une nouvelle categorie pour organiser vos produits</p>
    </div>
    
    <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nom de la categorie -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la categorie <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="Ex: Ordinateurs, Smartphones, Accessoires..."
                       required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Slug (auto-genere) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL)
                </label>
                <div class="relative">
                    <input type="text" 
                           name="slug" 
                           id="slug"
                           value="{{ old('slug') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('slug') border-red-500 @enderror"
                           placeholder="ordinateurs-portables">
                    <button type="button" 
                            onclick="generateSlug()"
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Laissez vide pour generation automatique</p>
                @error('slug')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Icône -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Icône (Font Awesome)
                </label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-500">
                        <i class="fas fa-{{ old('icon', 'tag') }}" id="icon-preview"></i>
                    </span>
                    <input type="text" 
                           name="icon" 
                           value="{{ old('icon') }}" 
                           id="icon-input"
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           placeholder="Ex: laptop, mobile, tablet, tv"
                           oninput="updateIconPreview(this.value)">
                </div>
                <p class="text-xs text-gray-500 mt-1">Utilisez le nom de l'icone Font Awesome (sans fa-)</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    <button type="button" onclick="setIcon('laptop')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-laptop mr-1"></i> laptop
                    </button>
                    <button type="button" onclick="setIcon('mobile-alt')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-mobile-alt mr-1"></i> mobile-alt
                    </button>
                    <button type="button" onclick="setIcon('tablet-alt')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-tablet-alt mr-1"></i> tablet-alt
                    </button>
                    <button type="button" onclick="setIcon('tv')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-tv mr-1"></i> tv
                    </button>
                    <button type="button" onclick="setIcon('headphones')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-headphones mr-1"></i> headphones
                    </button>
                    <button type="button" onclick="setIcon('print')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-print mr-1"></i> print
                    </button>
                    <button type="button" onclick="setIcon('tag')" class="px-2 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">
                        <i class="fas fa-tag mr-1"></i> tag
                    </button>
                </div>
            </div>
            
            <!-- Categorie parente -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Categorie parente
                </label>
                <select name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Aucune (categorie principale)</option>
                    @foreach($parentCategories ?? [] as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Selectionnez une categorie parente si necessaire</p>
            </div>
            
            <!-- Position -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Position d'affichage
                </label>
                <input type="number" 
                       name="position" 
                       value="{{ old('position', 0) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                       min="0">
                <p class="text-xs text-gray-500 mt-1">Les categories avec une position plus basse apparaissent en premier</p>
            </div>
            
            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea name="description" 
                          rows="4" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                          placeholder="Decrivez brievement cette categorie...">{{ old('description') }}</textarea>
            </div>
            
            <!-- SEO Meta -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Metadonnees SEO
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <input type="text" 
                               name="seo_meta[title]" 
                               value="{{ old('seo_meta.title') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                               placeholder="Titre SEO">
                    </div>
                    <div>
                        <input type="text" 
                               name="seo_meta[description]" 
                               value="{{ old('seo_meta.description') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                               placeholder="Description SEO">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-1">Optimisez votre categorie pour les moteurs de recherche</p>
            </div>
            
            <!-- Options -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Options
                </label>
                <div class="flex flex-wrap gap-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Categorie active</span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Boutons d'action -->
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.categories.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-times mr-2"></i> Annuler
            </a>
            <button type="reset" 
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-undo mr-2"></i> Reinitialiser
            </button>
            <button type="submit" 
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition flex items-center">
                <i class="fas fa-save mr-2"></i> Enregistrer
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Generer le slug automatiquement a partir du nom
    document.querySelector('[name="name"]').addEventListener('input', function() {
        const slugInput = document.querySelector('[name="slug"]');
        if (!slugInput.value || slugInput.dataset.auto === 'true') {
            const slug = this.value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slugInput.value = slug;
            slugInput.dataset.auto = 'true';
        }
    });
    
    // Generer le slug manuellement
    function generateSlug() {
        const name = document.querySelector('[name="name"]').value;
        const slugInput = document.querySelector('[name="slug"]');
        const slug = name
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        slugInput.value = slug;
        slugInput.dataset.auto = 'false';
    }
    
    // Mettre a jour l'apercu de l'icone
    function updateIconPreview(value) {
        const preview = document.getElementById('icon-preview');
        if (value) {
            preview.className = 'fas fa-' + value;
        } else {
            preview.className = 'fas fa-tag';
        }
    }
    
    // Definir une icone
    function setIcon(iconName) {
        document.getElementById('icon-input').value = iconName;
        updateIconPreview(iconName);
    }
    
    // Initialiser l'apercu de l'icone
    document.addEventListener('DOMContentLoaded', function() {
        const iconInput = document.getElementById('icon-input');
        if (iconInput.value) {
            updateIconPreview(iconInput.value);
        }
    });
</script>
@endpush
@endsection