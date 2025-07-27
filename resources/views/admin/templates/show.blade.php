@extends('layouts.admin')

@section('title', 'Détails du Template')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Détails du Template</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $template->name }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.templates.preview', $template) }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-eye mr-2"></i>Prévisualiser
                    </a>
                    <a href="{{ route('admin.templates.edit', $template) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-edit mr-2"></i>Modifier
                    </a>
                    <a href="{{ route('admin.templates.index') }}" 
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

    <!-- Template Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Informations du Template</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Slug</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->slug }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->description ?: 'Aucune description' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $template->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date de création</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dernière modification</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->updated_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cafés utilisant ce template</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $template->cafes()->count() }} cafés</p>
                        </div>

                        @if($template->preview_url)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">URL de prévisualisation</label>
                                <a href="{{ $template->preview_url }}" 
                                   target="_blank"
                                   class="mt-1 text-sm text-blue-600 hover:text-blue-900">
                                    {{ $template->preview_url }}
                                </a>
                            </div>
                        @endif

                        @if($template->thumbnail)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Miniature</label>
                                <img src="{{ asset('storage/' . $template->thumbnail) }}" 
                                     alt="{{ $template->name }}" 
                                     class="mt-1 h-20 w-20 object-cover rounded">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuration -->
    @if($template->config)
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Configuration</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if(isset($template->config['colors']))
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Couleurs</h4>
                            <div class="space-y-2">
                                @foreach($template->config['colors'] as $name => $color)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600 capitalize">{{ $name }}</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded border" style="background-color: {{ $color }}"></div>
                                            <span class="text-sm text-gray-900">{{ $color }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($template->config['fonts']))
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Polices</h4>
                            <div class="space-y-2">
                                @foreach($template->config['fonts'] as $name => $font)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600 capitalize">{{ $name }}</span>
                                        <span class="text-sm text-gray-900">{{ $font }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-3">Configuration JSON complète</h4>
                    <pre class="bg-gray-50 rounded-lg p-4 text-sm overflow-x-auto"><code>{{ json_encode($template->config, JSON_PRETTY_PRINT) }}</code></pre>
                </div>
            </div>
        </div>
    @endif

    <!-- Cafes using this template -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Cafés utilisant ce template</h3>
            
            @if($template->cafes()->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Café
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Propriétaire
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Statut
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($template->cafes()->with('user')->get() as $cafe)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($cafe->logo)
                                                <img class="h-10 w-10 rounded-full object-cover mr-3" src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                                    <i class="fas fa-store text-gray-500"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $cafe->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $cafe->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $cafe->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $cafe->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $cafe->is_published ? 'Publié' : 'Brouillon' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.cafes.show', $cafe) }}" 
                                           class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($cafe->is_published)
                                            <a href="{{ route('portfolio.show', $cafe->slug) }}" 
                                               target="_blank"
                                               class="text-green-600 hover:text-green-900">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-store text-gray-400 text-4xl mb-4"></i>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Aucun café</h4>
                    <p class="text-sm text-gray-500">Aucun café n'utilise actuellement ce template.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
            
            <div class="flex space-x-4">
                <form action="{{ route('admin.templates.toggle-active', $template) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" 
                            class="bg-{{ $template->is_active ? 'yellow' : 'green' }}-500 hover:bg-{{ $template->is_active ? 'yellow' : 'green' }}-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-{{ $template->is_active ? 'eye-slash' : 'eye' }} mr-2"></i>
                        {{ $template->is_active ? 'Désactiver' : 'Activer' }}
                    </button>
                </form>

                <a href="{{ route('admin.templates.edit', $template) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>

                @if($template->cafes()->count() === 0)
                    <form action="{{ route('admin.templates.destroy', $template) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce template ?')"
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-trash mr-2"></i>Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 