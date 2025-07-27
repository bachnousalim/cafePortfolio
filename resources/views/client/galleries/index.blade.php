<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - {{ $cafe->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-800">Client Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('client.dashboard') }}" class="text-gray-600 hover:text-gray-800">Dashboard</a>
                    <a href="{{ route('client.cafes.show', $cafe) }}" class="text-gray-600 hover:text-gray-800">Back to Cafe</a>
                    <span class="text-gray-700">Welcome, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-800">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 px-4">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Gallery Management</h2>
            <p class="text-gray-600 mt-2">{{ $cafe->name }}</p>
        </div>

        <!-- Add Gallery Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Create New Gallery</h3>
            <form method="POST" action="{{ route('client.galleries.store', $cafe) }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Gallery Name *</label>
                        <input type="text" name="name" id="name" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" name="description" id="description"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Create Gallery
                    </button>
                </div>
            </form>
        </div>

        <!-- Galleries -->
        <div class="space-y-6">
            @foreach($cafe->galleries as $gallery)
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-800">{{ $gallery->name }}</h3>
                                @if($gallery->description)
                                    <p class="text-gray-600 mt-1">{{ $gallery->description }}</p>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="toggleGalleryForm({{ $gallery->id }})" 
                                        class="text-blue-600 hover:text-blue-800">Edit</button>
                                <form method="POST" action="{{ route('client.galleries.destroy', $gallery) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure? This will delete all images in this gallery.')"
                                            class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Gallery Form (Hidden by default) -->
                    <div id="gallery-form-{{ $gallery->id }}" class="hidden px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <form method="POST" action="{{ route('client.galleries.update', $gallery) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="edit_name_{{ $gallery->id }}" class="block text-sm font-medium text-gray-700">Gallery Name *</label>
                                    <input type="text" name="name" id="edit_name_{{ $gallery->id }}" value="{{ $gallery->name }}" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="edit_description_{{ $gallery->id }}" class="block text-sm font-medium text-gray-700">Description</label>
                                    <input type="text" name="description" id="edit_description_{{ $gallery->id }}" value="{{ $gallery->description }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <div class="mt-4 flex space-x-2">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Update Gallery
                                </button>
                                <button type="button" onclick="toggleGalleryForm({{ $gallery->id }})" 
                                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Add Image Form -->
                    <div class="px-6 py-4 border-b border-gray-200">
                        <form method="POST" action="{{ route('client.galleries.images.store', $gallery) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="image_{{ $gallery->id }}" class="block text-sm font-medium text-gray-700">Image *</label>
                                    <input type="file" name="image" id="image_{{ $gallery->id }}" accept="image/*" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="title_{{ $gallery->id }}" class="block text-sm font-medium text-gray-700">Title</label>
                                    <input type="text" name="title" id="title_{{ $gallery->id }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="description_{{ $gallery->id }}" class="block text-sm font-medium text-gray-700">Description</label>
                                    <input type="text" name="description" id="description_{{ $gallery->id }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                    Add Image
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Gallery Images -->
                    <div class="p-6">
                        @if($gallery->galleryImages->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                @foreach($gallery->galleryImages as $image)
                                    <div class="border rounded-lg p-4">
                                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?: 'Gallery image' }}" 
                                             class="w-full h-32 object-cover rounded mb-2">
                                        @if($image->title)
                                            <h4 class="font-medium text-gray-800 text-sm">{{ $image->title }}</h4>
                                        @endif
                                        @if($image->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $image->description }}</p>
                                        @endif
                                        <div class="flex space-x-2 mt-2">
                                            <button onclick="toggleImageForm({{ $image->id }})" 
                                                    class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                            <form method="POST" action="{{ route('client.galleries.images.destroy', $image) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')"
                                                        class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No images in this gallery yet.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function toggleGalleryForm(galleryId) {
            const form = document.getElementById(`gallery-form-${galleryId}`);
            form.classList.toggle('hidden');
        }

        function toggleImageForm(imageId) {
            const form = document.getElementById(`image-form-${imageId}`);
            form.classList.toggle('hidden');
        }
    </script>
</body>
</html> 