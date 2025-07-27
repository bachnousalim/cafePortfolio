@extends('layouts.admin')

@section('title', 'Gestion des Templates')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Gestion des Templates</h1>
                    <p class="mt-1 text-sm text-gray-500">Gérez les templates disponibles pour les cafés</p>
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

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Templates Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($templates as $template)
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $template->name }}</h3>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $template->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-500 mb-4">{{ $template->description ?: 'Aucune description' }}</p>
                    
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span>Slug: {{ $template->slug }}</span>
                        <span>{{ $template->cafes()->count() }} cafés</span>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.templates.preview', $template) }}" 
                           class="flex-1 bg-blue-500 hover:bg-blue-700 text-white text-center py-2 px-4 rounded text-sm">
                            <i class="fas fa-eye mr-2"></i>Prévisualiser
                        </a>
                        
                        <form action="{{ route('admin.templates.toggle-active', $template) }}" method="POST" class="flex-1">
                            @csrf
                            @method('PUT')
                            <button type="submit" 
                                    class="w-full bg-{{ $template->is_active ? 'yellow' : 'green' }}-500 hover:bg-{{ $template->is_active ? 'yellow' : 'green' }}-700 text-white py-2 px-4 rounded text-sm">
                                <i class="fas fa-{{ $template->is_active ? 'eye-slash' : 'eye' }} mr-2"></i>
                                {{ $template->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white shadow rounded-lg p-6 text-center">
                    <i class="fas fa-palette text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun template trouvé</h3>
                    <p class="text-gray-500">Aucun template n'est disponible pour le moment.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Template Statistics -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Statistiques des Templates</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-palette text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-blue-600">Total Templates</p>
                            <p class="text-2xl font-semibold text-blue-900">{{ $templates->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-green-600">Templates Actifs</p>
                            <p class="text-2xl font-semibold text-green-900">{{ $templates->where('is_active', true)->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-store text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-purple-600">Cafés avec Template</p>
                            <p class="text-2xl font-semibold text-purple-900">{{ $totalCafesWithTemplate }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 