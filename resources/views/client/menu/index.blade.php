<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - {{ $cafe->name }}</title>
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
            <h2 class="text-3xl font-bold text-gray-800">Menu Management</h2>
            <p class="text-gray-600 mt-2">{{ $cafe->name }}</p>
        </div>

        <!-- Add Category Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Add New Category</h3>
            <form method="POST" action="{{ route('client.menu.categories.store', $cafe) }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Category Name *</label>
                        <input type="text" name="name" id="name" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" name="description" id="description"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="display_order" class="block text-sm font-medium text-gray-700">Display Order</label>
                        <input type="number" name="display_order" id="display_order" value="0"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Add Category
                    </button>
                </div>
            </form>
        </div>

        <!-- Menu Categories -->
        <div class="space-y-6">
            @foreach($categories as $category)
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-800">{{ $category->name }}</h3>
                            <div class="flex space-x-2">
                                <button onclick="toggleCategoryForm({{ $category->id }})" 
                                        class="text-blue-600 hover:text-blue-800">Edit</button>
                                <form method="POST" action="{{ route('client.menu.categories.destroy', $category) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure? This will delete all items in this category.')"
                                            class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </div>
                        @if($category->description)
                            <p class="text-gray-600 mt-1">{{ $category->description }}</p>
                        @endif
                    </div>

                    <!-- Edit Category Form (Hidden by default) -->
                    <div id="category-form-{{ $category->id }}" class="hidden px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <form method="POST" action="{{ route('client.menu.categories.update', $category) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="edit_name_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Category Name *</label>
                                    <input type="text" name="name" id="edit_name_{{ $category->id }}" value="{{ $category->name }}" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="edit_description_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Description</label>
                                    <input type="text" name="description" id="edit_description_{{ $category->id }}" value="{{ $category->description }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="edit_display_order_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Display Order</label>
                                    <input type="number" name="display_order" id="edit_display_order_{{ $category->id }}" value="{{ $category->display_order }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <div class="mt-4 flex space-x-2">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Update Category
                                </button>
                                <button type="button" onclick="toggleCategoryForm({{ $category->id }})" 
                                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Add Item Form -->
                    <div class="px-6 py-4 border-b border-gray-200">
                        <form method="POST" action="{{ route('client.menu.items.store', $category) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label for="item_name_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Item Name *</label>
                                    <input type="text" name="name" id="item_name_{{ $category->id }}" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="item_price_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Price *</label>
                                    <input type="number" name="price" id="item_price_{{ $category->id }}" step="0.01" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="item_description_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Description</label>
                                    <input type="text" name="description" id="item_description_{{ $category->id }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="item_image_{{ $category->id }}" class="block text-sm font-medium text-gray-700">Image</label>
                                    <input type="file" name="image" id="item_image_{{ $category->id }}" accept="image/*"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                    Add Item
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Menu Items -->
                    <div class="p-6">
                        @if($category->menuItems->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($category->menuItems as $item)
                                    <div class="border rounded-lg p-4">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="font-medium text-gray-800">{{ $item->name }}</h4>
                                                @if($item->description)
                                                    <p class="text-sm text-gray-600 mt-1">{{ $item->description }}</p>
                                                @endif
                                                <p class="text-lg font-semibold text-green-600 mt-2">${{ number_format($item->price, 2) }}</p>
                                            </div>
                                            <div class="flex flex-col space-y-1">
                                                <button onclick="toggleItemForm({{ $item->id }})" 
                                                        class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                                <form method="POST" action="{{ route('client.menu.items.destroy', $item) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Are you sure?')"
                                                            class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                                </form>
                                                <form method="POST" action="{{ route('client.menu.items.availability', $item) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" 
                                                            class="text-sm {{ $item->is_available ? 'text-green-600 hover:text-green-800' : 'text-yellow-600 hover:text-yellow-800' }}">
                                                        {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        @if($item->hasImage('image'))
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="mt-2 h-20 w-auto rounded">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No items in this category yet.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function toggleCategoryForm(categoryId) {
            const form = document.getElementById(`category-form-${categoryId}`);
            form.classList.toggle('hidden');
        }

        function toggleItemForm(itemId) {
            const form = document.getElementById(`item-form-${itemId}`);
            form.classList.toggle('hidden');
        }
    </script>
</body>
</html> 