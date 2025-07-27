@props([
    'type' => 'image',
    'model' => null,
    'field' => 'image',
    'label' => 'Image',
    'placeholder' => 'Glissez votre image ici ou cliquez pour sélectionner',
    'maxSize' => '5MB',
    'allowedTypes' => 'JPG, PNG, GIF'
])

@php
    $modelType = '';
    $modelId = '';
    $uploadUrl = '';
    
    if ($model) {
        if ($model instanceof \App\Models\Cafe) {
            $modelType = 'cafe';
            $modelId = $model->id;
            if ($field === 'logo') {
                $uploadUrl = route('client.images.cafe.logo', $model);
            } elseif ($field === 'cover_image') {
                $uploadUrl = route('client.images.cafe.cover', $model);
            }
        } elseif ($model instanceof \App\Models\MenuItem) {
            $modelType = 'menu_item';
            $modelId = $model->id;
            $uploadUrl = route('client.images.menu_item', $model);
        } elseif ($model instanceof \App\Models\GalleryImage) {
            $modelType = 'gallery_image';
            $modelId = $model->id;
            $uploadUrl = route('client.images.gallery', $model);
        }
    }
    
    $currentImage = $model ? $model->getImageUrl($field) : null;
@endphp

<div class="image-upload-component">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>
    
    <div class="image-drop-zone {{ $type }}-upload" 
         data-upload-url="{{ $uploadUrl }}"
         data-model-type="{{ $modelType }}"
         data-model-id="{{ $modelId }}"
         data-field="{{ $field }}">
        
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors cursor-pointer">
            
            <!-- Loading Spinner -->
            <div class="loading-spinner hidden">
                <div class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="ml-2 text-gray-600">Upload en cours...</span>
                </div>
            </div>
            
            <!-- Current Image Preview -->
            @if($currentImage)
                <div class="image-preview relative">
                    <img src="{{ $currentImage }}" alt="Current {{ $label }}" class="w-full h-48 object-cover rounded-lg">
                    <div class="absolute top-2 right-2">
                        <button type="button" class="remove-image bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600">
                            ×
                        </button>
                    </div>
                </div>
            @else
                <!-- Upload Interface -->
                <div class="image-preview">
                    <div class="flex flex-col items-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="mt-4">
                            <button type="button" class="upload-btn bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Sélectionner une image
                            </button>
                        </div>
                        <p class="mt-2 text-sm text-gray-600">{{ $placeholder }}</p>
                        <p class="mt-1 text-xs text-gray-500">
                            Types acceptés: {{ $allowedTypes }} | Taille max: {{ $maxSize }}
                        </p>
                    </div>
                </div>
            @endif
            
            <!-- Hidden File Input -->
            <input type="file" 
                   class="hidden" 
                   accept="image/jpeg,image/png,image/jpg,image/gif"
                   data-max-size="{{ $maxSize }}">
            
            <!-- Hidden Input for Form Submission -->
            <input type="hidden" name="{{ $field }}_path" value="{{ $currentImage }}">
        </div>
    </div>
    
    @error($field)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<style>
.image-drop-zone.drag-over {
    border-color: #3B82F6;
    background-color: #EFF6FF;
}

.image-drop-zone.drag-over .image-preview {
    opacity: 0.5;
}

.loading-spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.9);
    padding: 1rem;
    border-radius: 0.5rem;
    z-index: 10;
}
</style> 