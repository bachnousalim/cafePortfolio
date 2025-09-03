@extends('layouts.app')

@section('title', $cafe->name . ' - Client Dashboard')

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
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ $cafe->name }}</h2>
                <p class="mt-2 text-gray-600">Manage your cafe portfolio</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('client.cafes.edit', $cafe) }}" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Edit Cafe
                </a>
                @if($cafe->is_published)
                    <a href="{{ route('portfolio.show', $cafe->slug) }}" target="_blank" class="rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                        View Live
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Status Bar -->
    <div class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="rounded-full px-3 py-1 text-sm font-medium {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $cafe->is_published ? 'Published' : 'Draft' }}
                </span>
                <span class="text-gray-600">Created: {{ $cafe->created_at->format('M d, Y') }}</span>
            </div>
            <form method="POST" action="{{ route('client.cafes.publish', $cafe) }}" class="inline">
                @csrf
                @method('PUT')
                <button type="submit" class="rounded-md px-4 py-2 text-white {{ $cafe->is_published ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}">
                    {{ $cafe->is_published ? 'Unpublish' : 'Publish' }}
                </button>
            </form>
        </div>
        @if($cafe->logo || $cafe->cover_image)
            <div class="mt-4 flex items-center space-x-6">
                @if($cafe->logo)
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Logo</p>
                        <img src="{{ $cafe->getImageUrl('logo') }}" alt="Logo" class="h-16 w-auto rounded border border-slate-200">
                    </div>
                @endif
                @if($cafe->cover_image)
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Cover</p>
                        <img src="{{ $cafe->getImageUrl('cover_image') }}" alt="Cover" class="h-16 w-auto rounded border border-slate-200">
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Template Selection -->
    <div class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-semibold text-slate-900">Template</h3>
        @if($activeTemplate)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-700"><strong>Current Template:</strong> {{ $activeTemplate->name }}</p>
                    @if($activeTemplate->description)
                        <p class="mt-1 text-sm text-slate-600">{{ $activeTemplate->description }}</p>
                    @endif
                </div>
                <a href="{{ route('client.cafes.preview', ['cafe' => $cafe, 'template' => $activeTemplate]) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                    Preview
                </a>
            </div>
        @else
            <p class="text-slate-600">No template selected</p>
        @endif

        <!-- Template Selection Form -->
        <form method="POST" action="{{ route('client.cafes.template', $cafe) }}" class="mt-4">
            @csrf
            <div class="flex items-center space-x-4">
                <select name="template_id" class="rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select a template</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" {{ $activeTemplate && $activeTemplate->id === $template->id ? 'selected' : '' }}>
                            {{ $template->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Apply Template
                </button>
            </div>
        </form>
    </div>

    <!-- Management Sections -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Menu Management -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center">
                <div class="mr-3 rounded-full bg-blue-100 p-2 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-medium text-slate-900">Menu</h4>
            </div>
            <p class="mb-4 text-sm text-slate-600">Manage your cafe menu with categories and items</p>
            <a href="{{ route('client.menu.index', $cafe) }}" class="block w-full rounded-md bg-blue-50 px-4 py-2 text-center text-blue-700 hover:bg-blue-100">
                Manage Menu
            </a>
        </div>

        <!-- Gallery Management -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center">
                <div class="mr-3 rounded-full bg-green-100 p-2 text-green-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-medium text-slate-900">Gallery</h4>
            </div>
            <p class="mb-4 text-sm text-slate-600">Upload and organize photos of your cafe</p>
            <a href="{{ route('client.galleries.index', $cafe) }}" class="block w-full rounded-md bg-green-50 px-4 py-2 text-center text-green-700 hover:bg-green-100">
                Manage Gallery
            </a>
        </div>

        <!-- Social Links -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center">
                <div class="mr-3 rounded-full bg-purple-100 p-2 text-purple-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-medium text-slate-900">Social Links</h4>
            </div>
            <p class="mb-4 text-sm text-slate-600">Add your social media profiles</p>
            <a href="{{ route('client.social_links.index', $cafe) }}" class="block w-full rounded-md bg-purple-50 px-4 py-2 text-center text-purple-700 hover:bg-purple-100">
                Manage Links
            </a>
        </div>

        <!-- Settings -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center">
                <div class="mr-3 rounded-full bg-gray-100 p-2 text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-medium text-slate-900">Settings</h4>
            </div>
            <p class="mb-4 text-sm text-slate-600">Edit cafe information and settings</p>
            <a href="{{ route('client.cafes.edit', $cafe) }}" class="block w-full rounded-md bg-slate-100 px-4 py-2 text-center text-slate-700 hover:bg-slate-200">
                Edit Settings
            </a>
        </div>
    </div>

    <!-- Cafe Information -->
    <div class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-semibold text-slate-900">Cafe Information</h3>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <h4 class="mb-2 font-medium text-slate-700">Contact Information</h4>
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
                <h4 class="mb-2 font-medium text-slate-700">Address</h4>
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
@endsection
