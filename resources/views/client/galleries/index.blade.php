@extends('layouts.app')

@section('title', 'Gallery Management - ' . $cafe->name)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-slate-900">Gallery Management</h2>
        <p class="mt-2 text-slate-600">{{ $cafe->name }}</p>
    </div>

    <!-- Add Gallery Form -->
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-medium text-slate-900">Create New Gallery</h3>
        <form method="POST" action="{{ route('client.galleries.store', $cafe) }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Gallery Name *</label>
                    <input type="text" name="name" id="name" required
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <input type="text" name="description" id="description"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Create Gallery
                </button>
            </div>
        </form>
    </div>

    <!-- Galleries -->
    <div class="space-y-6">
        @foreach($cafe->galleries as $gallery)
            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ $gallery->name }}</h3>
                            @if($gallery->description)
                                <p class="mt-1 text-slate-600">{{ $gallery->description }}</p>
                            @endif
                        </div>
                        <div class="flex space-x-2">
                            <button type="button" data-gallery-id="{{ $gallery->id }}" class="js-toggle-gallery text-blue-600 hover:text-blue-800">Edit</button>
                            <form method="POST" action="{{ route('client.galleries.destroy', $gallery) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure? This will delete all images in this gallery.')" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Gallery Form (Hidden by default) -->
                <div id="gallery-form-{{ $gallery->id }}" class="hidden border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <form method="POST" action="{{ route('client.galleries.update', $gallery) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="edit_name_{{ $gallery->id }}" class="block text-sm font-medium text-slate-700">Gallery Name *</label>
                                <input type="text" name="name" id="edit_name_{{ $gallery->id }}" value="{{ $gallery->name }}" required
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="edit_description_{{ $gallery->id }}" class="block text-sm font-medium text-slate-700">Description</label>
                                <input type="text" name="description" id="edit_description_{{ $gallery->id }}" value="{{ $gallery->description }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                Update Gallery
                            </button>
                            <button type="button" data-gallery-id="{{ $gallery->id }}" class="js-toggle-gallery rounded-md bg-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-400">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Add Image Form -->
                <div class="border-b border-slate-200 px-6 py-4">
                    <form method="POST" action="{{ route('client.galleries.images.store', $gallery) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="image_{{ $gallery->id }}" class="block text-sm font-medium text-slate-700">Image *</label>
                                <input type="file" name="image" id="image_{{ $gallery->id }}" accept="image/*" required
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="title_{{ $gallery->id }}" class="block text-sm font-medium text-slate-700">Title</label>
                                <input type="text" name="title" id="title_{{ $gallery->id }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="description_{{ $gallery->id }}" class="block text-sm font-medium text-slate-700">Description</label>
                                <input type="text" name="description" id="description_{{ $gallery->id }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                                Add Image
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Gallery Images -->
                <div class="p-6">
                    @if($gallery->galleryImages->count() > 0)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach($gallery->galleryImages as $image)
                                <div class="rounded-lg border border-slate-200 p-4">
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?: 'Gallery image' }}" class="mb-2 h-32 w-full rounded object-cover">
                                    @if($image->title)
                                        <h4 class="text-sm font-medium text-slate-900">{{ $image->title }}</h4>
                                    @endif
                                    @if($image->description)
                                        <p class="mt-1 text-sm text-slate-600">{{ $image->description }}</p>
                                    @endif
                                    <div class="mt-2 flex space-x-2">
                                        <button type="button" data-image-id="{{ $image->id }}" class="js-toggle-image text-sm text-blue-600 hover:text-blue-800">Edit</button>
                                        <form method="POST" action="{{ route('client.galleries.images.destroy', $image) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="py-4 text-center text-slate-500">No images in this gallery yet.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    function toggleGalleryForm(galleryId) {
        const form = document.getElementById(`gallery-form-${galleryId}`);
        if (form) form.classList.toggle('hidden');
    }

    function toggleImageForm(imageId) {
        const form = document.getElementById(`image-form-${imageId}`);
        if (form) form.classList.toggle('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-toggle-gallery').forEach(btn => {
            btn.addEventListener('click', () => toggleGalleryForm(btn.getAttribute('data-gallery-id')));
        });
        document.querySelectorAll('.js-toggle-image').forEach(btn => {
            btn.addEventListener('click', () => toggleImageForm(btn.getAttribute('data-image-id')));
        });
    });
</script>
@endsection
