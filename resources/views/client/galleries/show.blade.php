@extends('layouts.app')

@section('title', $gallery->name . ' - Galerie')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $gallery->name }}</h1>
            @if($gallery->description)
                <p class="text-gray-600 mt-2">{{ $gallery->description }}</p>
            @endif
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('client.galleries.index', $gallery->cafe) }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux galeries
            </a>
            <button onclick="openUploadModal()" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Ajouter une image
            </button>
        </div>
    </div>

    <!-- Gallery Stats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $gallery->galleryImages->count() }}</div>
                <div class="text-gray-600">Images</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ $gallery->cafe->name }}</div>
                <div class="text-gray-600">Café</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-600">{{ $gallery->created_at->format('d/m/Y') }}</div>
                <div class="text-gray-600">Créée le</div>
            </div>
        </div>
    </div>

    <!-- Gallery Images -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Images de la galerie</h2>
        
        @if($gallery->galleryImages->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($gallery->galleryImages as $image)
                    <div class="bg-gray-50 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                        <div class="relative">
                            <img src="{{ $image->getImageUrl('image') }}" 
                                 alt="{{ $image->title ?? 'Gallery Image' }}" 
                                 class="w-full h-48 object-cover">
                            
                            <!-- Image Actions -->
                            <div class="absolute top-2 right-2 flex space-x-2">
                                <button onclick="editImage({{ $image->id }})" 
                                        class="bg-blue-500 text-white p-2 rounded-full hover:bg-blue-600 transition">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button onclick="deleteImage({{ $image->id }})" 
                                        class="bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            @if($image->title)
                                <h3 class="font-semibold text-gray-900 mb-2">{{ $image->title }}</h3>
                            @endif
                            @if($image->description)
                                <p class="text-gray-600 text-sm">{{ $image->description }}</p>
                            @endif
                            <div class="mt-3 text-xs text-gray-500">
                                Ajoutée le {{ $image->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune image</h3>
                <p class="text-gray-500 mb-6">Cette galerie ne contient pas encore d'images.</p>
                <button onclick="openUploadModal()" 
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>Ajouter la première image
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Upload Image Modal -->
<div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Ajouter une image</h3>
                <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="{{ route('client.galleries.images.store', $gallery) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="p-6">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Image
                    </label>
                    <input type="file" 
                           name="image" 
                           accept="image/*" 
                           required 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Titre (optionnel)
                    </label>
                    <input type="text" 
                           name="title" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description (optionnel)
                    </label>
                    <textarea name="description" 
                              rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeUploadModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Ajouter l'image
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Image Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Modifier l'image</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="editForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Titre
                    </label>
                    <input type="text" 
                           name="title" 
                           id="editTitle"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" 
                              id="editDescription"
                              rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeEditModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Modifier
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-gray-900">Confirmer la suppression</h3>
                </div>
                <p class="text-gray-600 mb-6">Êtes-vous sûr de vouloir supprimer cette image ? Cette action est irréversible.</p>
                
                <div class="flex justify-end space-x-3">
                    <button onclick="closeDeleteModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Annuler
                    </button>
                    <form id="deleteForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openUploadModal() {
    document.getElementById('uploadModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
}

function editImage(imageId) {
    // Fetch image data and populate form
    fetch(`/client/gallery-images/${imageId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('editTitle').value = data.title || '';
            document.getElementById('editDescription').value = data.description || '';
            document.getElementById('editForm').action = `/client/gallery-images/${imageId}`;
            document.getElementById('editModal').classList.remove('hidden');
        });
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function deleteImage(imageId) {
    document.getElementById('deleteForm').action = `/client/gallery-images/${imageId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('fixed')) {
        event.target.classList.add('hidden');
    }
});
</script>
@endpush 