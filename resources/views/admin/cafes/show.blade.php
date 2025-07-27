@extends('layouts.admin')

@section('title', 'Détails du Café')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Détails du Café</h1>
                    <p class="mt-1 text-sm text-gray-500">Informations complètes sur le café</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.cafes.preview', $cafe) }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-external-link-alt mr-2"></i>Prévisualiser
                    </a>
                    <a href="{{ route('admin.cafes.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Cafe Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Informations du Café</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center mb-4">
                        @if($cafe->logo)
                            <img class="h-16 w-16 rounded-full object-cover mr-4" src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}">
                        @else
                            <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center mr-4">
                                <i class="fas fa-store text-gray-500 text-xl"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="text-xl font-semibold text-gray-900">{{ $cafe->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $cafe->slug }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->description ?: 'Aucune description' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Adresse</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->address ?: 'Aucune adresse' }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Ville</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cafe->city ?: 'Non spécifiée' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pays</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cafe->country ?: 'Non spécifié' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->phone ?: 'Non spécifié' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->email ?: 'Non spécifié' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $cafe->is_published ? 'Publié' : 'Brouillon' }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Template</label>
                            @if($cafe->activeTemplate())
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $cafe->activeTemplate()->name }}
                                </span>
                            @else
                                <span class="text-sm text-gray-500">Aucun template assigné</span>
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Propriétaire</label>
                            <div class="mt-1">
                                <p class="text-sm font-medium text-gray-900">{{ $cafe->user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $cafe->user->email }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date de création</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dernière modification</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->updated_at->format('d/m/Y H:i') }}</p>
                        </div>

                        @if($cafe->is_published)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">URL publique</label>
                                <a href="{{ route('portfolio.show', $cafe->slug) }}" 
                                   target="_blank"
                                   class="text-sm text-blue-600 hover:text-blue-900">
                                    {{ route('portfolio.show', $cafe->slug) }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
            
            <div class="flex space-x-4">
                <form action="{{ route('admin.cafes.publish', $cafe) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" 
                            class="bg-{{ $cafe->is_published ? 'yellow' : 'green' }}-500 hover:bg-{{ $cafe->is_published ? 'yellow' : 'green' }}-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-{{ $cafe->is_published ? 'eye-slash' : 'eye' }} mr-2"></i>
                        {{ $cafe->is_published ? 'Dépublier' : 'Publier' }}
                    </button>
                </form>

                @if($cafe->is_published)
                    <a href="{{ route('portfolio.show', $cafe->slug) }}" 
                       target="_blank"
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-external-link-alt mr-2"></i>Voir en ligne
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-utensils text-white"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Menu Items</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $cafe->menuItems()->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-images text-white"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Images</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $cafe->galleryImages()->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-share-alt text-white"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Liens sociaux</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $cafe->socialLinks()->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 