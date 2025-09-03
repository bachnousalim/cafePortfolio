@extends('layouts.app')

@section('title', 'Menu Management - ' . $cafe->name)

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
        <h2 class="text-3xl font-bold text-gray-900">Menu Management</h2>
        <p class="mt-2 text-gray-600">{{ $cafe->name }}</p>
    </div>

    <!-- Add Category Form -->
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-medium text-slate-900">Add New Category</h3>
        <form method="POST" action="{{ route('client.menu.categories.store', $cafe) }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Category Name *</label>
                    <input type="text" name="name" id="name" required
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <input type="text" name="description" id="description"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="display_order" class="block text-sm font-medium text-slate-700">Display Order</label>
                    <input type="number" name="display_order" id="display_order" value="0"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Add Category
                </button>
            </div>
        </form>
    </div>

    <!-- Menu Categories -->
    <div class="space-y-6">
        @foreach($categories as $category)
            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $category->name }}</h3>
                        <div class="flex space-x-2">
                            <button type="button" data-category-id="{{ $category->id }}" class="js-toggle-category text-blue-600 hover:text-blue-800">Edit</button>
                            <form method="POST" action="{{ route('client.menu.categories.destroy', $category) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure? This will delete all items in this category.')" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </div>
                    @if($category->description)
                        <p class="mt-1 text-slate-600">{{ $category->description }}</p>
                    @endif
                </div>

                <!-- Edit Category Form (Hidden by default) -->
                <div id="category-form-{{ $category->id }}" class="hidden border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <form method="POST" action="{{ route('client.menu.categories.update', $category) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="edit_name_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Category Name *</label>
                                <input type="text" name="name" id="edit_name_{{ $category->id }}" value="{{ $category->name }}" required
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="edit_description_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Description</label>
                                <input type="text" name="description" id="edit_description_{{ $category->id }}" value="{{ $category->description }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="edit_display_order_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Display Order</label>
                                <input type="number" name="display_order" id="edit_display_order_{{ $category->id }}" value="{{ $category->display_order }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                Update Category
                            </button>
                            <button type="button" data-category-id="{{ $category->id }}" class="js-toggle-category rounded-md bg-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-400">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Add Item Form -->
                <div class="border-b border-slate-200 px-6 py-4">
                    <form method="POST" action="{{ route('client.menu.items.store', $category) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                            <div>
                                <label for="item_name_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Item Name *</label>
                                <input type="text" name="name" id="item_name_{{ $category->id }}" required
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="item_price_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Price *</label>
                                <input type="number" name="price" id="item_price_{{ $category->id }}" step="0.01" required
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="item_description_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Description</label>
                                <input type="text" name="description" id="item_description_{{ $category->id }}"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="item_image_{{ $category->id }}" class="block text-sm font-medium text-slate-700">Image</label>
                                <input type="file" name="image" id="item_image_{{ $category->id }}" accept="image/*"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                                Add Item
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Menu Items -->
                <div class="p-6">
                    @if($category->menuItems->count() > 0)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($category->menuItems as $item)
                                <div class="rounded-lg border border-slate-200 p-4">
                                    <div class="flex items-start justify-between">
        							<div class="flex-1">
                                            <h4 class="font-medium text-slate-900">{{ $item->name }}</h4>
                                            @if($item->description)
                                                <p class="mt-1 text-sm text-slate-600">{{ $item->description }}</p>
                                            @endif
                                            <p class="mt-2 text-lg font-semibold text-green-600">${{ number_format($item->price, 2) }}</p>
                                        </div>
                                        <div class="flex flex-col space-y-1">
                                            <button type="button" data-item-id="{{ $item->id }}" class="js-toggle-item text-sm text-blue-600 hover:text-blue-800">Edit</button>
                                            <form method="POST" action="{{ route('client.menu.items.destroy', $item) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                            </form>
                                            <form method="POST" action="{{ route('client.menu.items.availability', $item) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="text-sm {{ $item->is_available ? 'text-green-600 hover:text-green-800' : 'text-yellow-600 hover:text-yellow-800' }}">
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
                        <p class="py-4 text-center text-slate-500">No items in this category yet.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    function toggleCategoryForm(categoryId) {
        const form = document.getElementById(`category-form-${categoryId}`);
        if (form) form.classList.toggle('hidden');
    }

    function toggleItemForm(itemId) {
        const form = document.getElementById(`item-form-${itemId}`);
        if (form) form.classList.toggle('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-toggle-category').forEach(btn => {
            btn.addEventListener('click', () => toggleCategoryForm(btn.getAttribute('data-category-id')));
        });
        document.querySelectorAll('.js-toggle-item').forEach(btn => {
            btn.addEventListener('click', () => toggleItemForm(btn.getAttribute('data-item-id')));
        });
    });
</script>
@endsection
