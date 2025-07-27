<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cafe->name }} - Cafe Portfolio Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('client.dashboard') }}" class="text-xl font-semibold text-gray-800">Cafe Portfolio Platform</a>
                </div>
                <div class="flex items-center space-x-4">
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
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">{{ $cafe->name }}</h2>
                    <p class="text-gray-600 mt-2">Manage your cafe portfolio</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('client.cafes.edit', $cafe) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Edit Cafe
                    </a>
                    @if($cafe->is_published)
                        <a href="{{ route('portfolio.show', $cafe->slug) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                            View Live
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Bar -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $cafe->is_published ? 'Published' : 'Draft' }}
                    </span>
                    <span class="text-gray-600">Created: {{ $cafe->created_at->format('M d, Y') }}</span>
                </div>
                <form method="POST" action="{{ route('client.cafes.publish', $cafe) }}" class="inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="px-4 py-2 rounded-md {{ $cafe->is_published ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white transition duration-200">
                        {{ $cafe->is_published ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Template Selection -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Template</h3>
            @if($activeTemplate)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-700"><strong>Current Template:</strong> {{ $activeTemplate->name }}</p>
                        @if($activeTemplate->description)
                            <p class="text-gray-600 text-sm mt-1">{{ $activeTemplate->description }}</p>
                        @endif
                    </div>
                    <a href="{{ route('client.cafes.preview', ['cafe' => $cafe, 'template' => $activeTemplate]) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                        Preview
                    </a>
                </div>
            @else
                <p class="text-gray-600">No template selected</p>
            @endif

            <!-- Template Selection Form -->
            <form method="POST" action="{{ route('client.cafes.template', $cafe) }}" class="mt-4">
                @csrf
                <div class="flex items-center space-x-4">
                    <select name="template_id" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select a template</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}" {{ $activeTemplate && $activeTemplate->id === $template->id ? 'selected' : '' }}>
                                {{ $template->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        Apply Template
                    </button>
                </div>
            </form>
        </div>

        <!-- Management Sections -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Menu Management -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800">Menu</h4>
                </div>
                <p class="text-gray-600 text-sm mb-4">Manage your cafe menu with categories and items</p>
                <a href="{{ route('client.menu.index', $cafe) }}" class="block w-full text-center bg-blue-100 text-blue-700 px-4 py-2 rounded-md hover:bg-blue-200 transition duration-200">
                    Manage Menu
                </a>
            </div>

            <!-- Gallery Management -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-green-100 text-green-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800">Gallery</h4>
                </div>
                <p class="text-gray-600 text-sm mb-4">Upload and organize photos of your cafe</p>
                <a href="{{ route('client.galleries.index', $cafe) }}" class="block w-full text-center bg-green-100 text-green-700 px-4 py-2 rounded-md hover:bg-green-200 transition duration-200">
                    Manage Gallery
                </a>
            </div>

            <!-- Social Links -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-purple-100 text-purple-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800">Social Links</h4>
                </div>
                <p class="text-gray-600 text-sm mb-4">Add your social media profiles</p>
                <a href="{{ route('client.social_links.index', $cafe) }}" class="block w-full text-center bg-purple-100 text-purple-700 px-4 py-2 rounded-md hover:bg-purple-200 transition duration-200">
                    Manage Links
                </a>
            </div>

            <!-- Settings -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-gray-100 text-gray-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800">Settings</h4>
                </div>
                <p class="text-gray-600 text-sm mb-4">Edit cafe information and settings</p>
                <a href="{{ route('client.cafes.edit', $cafe) }}" class="block w-full text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-200">
                    Edit Settings
                </a>
            </div>
        </div>

        <!-- Cafe Information -->
        <div class="bg-white rounded-lg shadow p-6 mt-8">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Cafe Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-700 mb-2">Contact Information</h4>
                    <div class="space-y-2 text-sm">
                        @if($cafe->phone)
                            <p><span class="font-medium">Phone:</span> {{ $cafe->phone }}</p>
                        @endif
                        @if($cafe->email)
                            <p><span class="font-medium">Email:</span> {{ $cafe->email }}</p>
                        @endif
                        @if($cafe->website)
                            <p><span class="font-medium">Website:</span> <a href="{{ $cafe->website }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ $cafe->website }}</a></p>
                        @endif
                    </div>
                </div>
                <div>
                    <h4 class="font-medium text-gray-700 mb-2">Address</h4>
                    <div class="space-y-2 text-sm">
                        @if($cafe->address)
                            <p>{{ $cafe->address }}</p>
                        @endif
                        @if($cafe->city || $cafe->state || $cafe->zip_code)
                            <p>
                                {{ $cafe->city }}{{ $cafe->city && ($cafe->state || $cafe->zip_code) ? ',' : '' }}
                                {{ $cafe->state }} {{ $cafe->zip_code }}
                            </p>
                        @endif
                        @if($cafe->country)
                            <p>{{ $cafe->country }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 