@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Exemple d'Upload d'Images</h1>
    
    <!-- Café Logo Upload -->
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Logo du Café</h2>
        <x-image-upload 
            type="cafe-logo"
            :model="$cafe"
            field="logo"
            label="Logo du café"
            placeholder="Glissez votre logo ici (format carré recommandé)"
            maxSize="2MB"
            allowedTypes="JPG, PNG, GIF" />
    </div>
    
    <!-- Café Cover Upload -->
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Image de Couverture</h2>
        <x-image-upload 
            type="cafe-cover"
            :model="$cafe"
            field="cover_image"
            label="Image de couverture"
            placeholder="Glissez votre image de couverture ici (format paysage recommandé)"
            maxSize="5MB"
            allowedTypes="JPG, PNG, GIF" />
    </div>
    
    <!-- Menu Item Upload -->
    @if(isset($menuItem))
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Image du Plat</h2>
        <x-image-upload 
            type="menu-item"
            :model="$menuItem"
            field="image"
            label="Image du plat"
            placeholder="Glissez l'image du plat ici"
            maxSize="2MB"
            allowedTypes="JPG, PNG, GIF" />
    </div>
    @endif
    
    <!-- Gallery Image Upload -->
    @if(isset($galleryImage))
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Image de Galerie</h2>
        <x-image-upload 
            type="gallery"
            :model="$galleryImage"
            field="image"
            label="Image de galerie"
            placeholder="Glissez votre image de galerie ici"
            maxSize="5MB"
            allowedTypes="JPG, PNG, GIF" />
    </div>
    @endif
    
    <!-- Information sur le stockage -->
    <div class="mt-12 p-6 bg-blue-50 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-900 mb-4">📁 Structure des Dossiers</h3>
        <div class="text-sm text-blue-800 space-y-2">
            <p><strong>Stockage :</strong> <code>storage/app/public/cafes/{cafe_id}/</code></p>
            <ul class="list-disc list-inside ml-4 space-y-1">
                <li><code>logos/</code> - Logos des cafés</li>
                <li><code>covers/</code> - Images de couverture</li>
                <li><code>menu/</code> - Images des plats</li>
                <li><code>gallery/</code> - Images de galerie</li>
                <li><code>misc/</code> - Autres images</li>
            </ul>
            <p class="mt-4"><strong>URL publique :</strong> <code>/storage/cafes/{cafe_id}/...</code></p>
        </div>
    </div>
    
    <!-- Fonctionnalités -->
    <div class="mt-8 grid md:grid-cols-2 gap-6">
        <div class="p-6 bg-green-50 rounded-lg">
            <h3 class="text-lg font-semibold text-green-900 mb-4">✅ Fonctionnalités</h3>
            <ul class="text-sm text-green-800 space-y-2">
                <li>• Drag & Drop</li>
                <li>• Preview en temps réel</li>
                <li>• Validation des types de fichiers</li>
                <li>• Limitation de taille</li>
                <li>• Noms de fichiers uniques</li>
                <li>• Suppression automatique des anciennes images</li>
                <li>• Organisation par café et type</li>
            </ul>
        </div>
        
        <div class="p-6 bg-yellow-50 rounded-lg">
            <h3 class="text-lg font-semibold text-yellow-900 mb-4">🔧 Configuration</h3>
            <ul class="text-sm text-yellow-800 space-y-2">
                <li>• Lien symbolique créé</li>
                <li>• Service ImageService configuré</li>
                <li>• Trait HasImages ajouté aux modèles</li>
                <li>• Routes d'upload définies</li>
                <li>• JavaScript d'upload inclus</li>
                <li>• Composant Blade créé</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/image-upload.js') }}"></script>
@endpush
@endsection 