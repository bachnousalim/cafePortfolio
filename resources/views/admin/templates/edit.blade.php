@extends('layouts.admin')

@section('title', 'Modifier le Template')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Modifier le Template</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $template->name }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.templates.show', $template) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-eye mr-2"></i>Voir
                    </a>
                    <a href="{{ route('admin.templates.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        Il y a {{ $errors->count() }} erreur(s) à corriger :
                    </h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('admin.templates.update', $template) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nom du Template</label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name', $template->name) }}" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required>
                        <p class="mt-1 text-sm text-gray-500">Nom affiché pour ce template</p>
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                        <input type="text" name="slug" id="slug" 
                               value="{{ old('slug', $template->slug) }}" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required>
                        <p class="mt-1 text-sm text-gray-500">Identifiant unique pour ce template</p>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('description', $template->description) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Description détaillée du template</p>
                    </div>

                    <div>
                        <label for="preview_url" class="block text-sm font-medium text-gray-700">URL de Prévisualisation</label>
                        <input type="url" name="preview_url" id="preview_url" 
                               value="{{ old('preview_url', $template->preview_url) }}" 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <p class="mt-1 text-sm text-gray-500">URL vers une prévisualisation du template (optionnel)</p>
                    </div>

                    <div>
                        <label for="config" class="block text-sm font-medium text-gray-700">Configuration JSON</label>
                        <textarea name="config" id="config" rows="8" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm font-mono text-sm">{{ old('config', $template->config ? json_encode($template->config, JSON_PRETTY_PRINT) : '{
  "colors": {
    "primary": "#3B82F6",
    "secondary": "#6B7280",
    "accent": "#F59E0B",
    "background": "#FFFFFF",
    "text": "#1F2937",
    "text-light": "#6B7280"
  },
  "fonts": {
    "heading": "Inter, sans-serif",
    "body": "Inter, sans-serif"
  }
}') }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Configuration JSON pour les couleurs et polices du template</p>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" 
                               {{ old('is_active', $template->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Template actif
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('admin.templates.show', $template) }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Current Usage -->
    @if($template->cafes()->count() > 0)
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Cafés utilisant ce template</h3>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Attention</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>Ce template est utilisé par {{ $template->cafes()->count() }} café(s). 
                                Les modifications peuvent affecter l'apparence de ces cafés.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection 