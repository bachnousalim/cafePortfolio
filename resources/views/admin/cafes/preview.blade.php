@extends('layouts.admin')

@section('title', 'Prévisualisation - ' . $cafe->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Prévisualisation du Café</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $cafe->name }} - {{ $cafe->description ?: 'Aucune description' }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.cafes.show', $cafe) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-eye mr-2"></i>Détails
                    </a>
                    <a href="{{ route('admin.cafes.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Cafe Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Informations du Café</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Slug</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->slug }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->description ?: 'Aucune description' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $cafe->is_published ? 'Publié' : 'Brouillon' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Propriétaire</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->user->name }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $cafe->user->email }}</p>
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
                            <label class="block text-sm font-medium text-gray-700">Date de création</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dernière modification</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Informations de Contact</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->phone ?: 'Non spécifié' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->email ?: 'Non spécifié' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site web</label>
                            @if($cafe->website)
                                <a href="{{ $cafe->website }}" target="_blank" class="mt-1 text-sm text-blue-600 hover:text-blue-900">
                                    {{ $cafe->website }}
                                </a>
                            @else
                                <p class="mt-1 text-sm text-gray-500">Non spécifié</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Adresse</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->address ?: 'Non spécifiée' }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Ville</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cafe->city ?: 'Non spécifiée' }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code postal</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cafe->zip_code ?: 'Non spécifié' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pays</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $cafe->country ?: 'Non spécifié' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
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

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-palette text-white"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Template</dt>
                            <dd class="text-lg font-medium text-gray-900">
                                @if($cafe->activeTemplate())
                                    {{ $cafe->activeTemplate()->name }}
                                @else
                                    Aucun
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Section -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Prévisualisation</h3>
            
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                <div class="max-w-md mx-auto">
                    <i class="fas fa-store text-gray-400 text-4xl mb-4"></i>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Prévisualisation du Café</h4>
                    <p class="text-sm text-gray-500 mb-4">
                        Ce café utilise le template "{{ $cafe->activeTemplate() ? $cafe->activeTemplate()->name : 'Aucun template' }}".
                    </p>
                    
                    @if($cafe->is_published)
                        <a href="{{ route('portfolio.show', $cafe->slug) }}" 
                           target="_blank"
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Voir le portfolio en ligne
                        </a>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Café non publié</h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>Ce café n'est pas encore publié. Publiez-le pour voir le portfolio en ligne.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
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

                <a href="{{ route('admin.cafes.show', $cafe) }}" 
                   class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-eye mr-2"></i>Voir les détails
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Activité Récente</h3>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-utensils text-blue-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Menu Items</p>
                            <p class="text-sm text-gray-500">{{ $cafe->menuItems()->count() }} éléments</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $cafe->menuItems()->latest()->first() ? $cafe->menuItems()->latest()->first()->created_at->diffForHumans() : 'Aucun' }}
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-images text-green-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Images de Galerie</p>
                            <p class="text-sm text-gray-500">{{ $cafe->galleryImages()->count() }} images</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $cafe->galleryImages()->latest()->first() ? $cafe->galleryImages()->latest()->first()->created_at->diffForHumans() : 'Aucune' }}
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-share-alt text-purple-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Liens Sociaux</p>
                            <p class="text-sm text-gray-500">{{ $cafe->socialLinks()->count() }} liens</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $cafe->socialLinks()->latest()->first() ? $cafe->socialLinks()->latest()->first()->created_at->diffForHumans() : 'Aucun' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 