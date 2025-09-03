@extends('layouts.app')

@section('title', 'My Cafes - Client Dashboard')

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
                <h2 class="text-3xl font-bold text-gray-900">My Cafes</h2>
                <p class="mt-2 text-gray-600">Manage your cafe portfolios</p>
            </div>
            <a href="{{ route('client.cafes.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Create New Cafe
            </a>
        </div>
    </div>

    <!-- Cafes Grid -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-900">Your Cafes ({{ $cafes->count() }})</h3>
        </div>
        <div class="p-6">
            @if($cafes->count() > 0)
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($cafes as $cafe)
                        <div class="rounded-lg border border-slate-200 p-6 transition hover:shadow-md">
                            <div class="mb-4 flex items-center justify-between">
                                <h4 class="text-lg font-semibold text-slate-900">{{ $cafe->name }}</h4>
                                <span class="rounded-full px-2 py-1 text-xs {{ $cafe->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $cafe->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>

                            @if($cafe->description)
                                <p class="mb-4 text-slate-600">{{ Str::limit($cafe->description, 100) }}</p>
                            @endif

                            <div class="mb-4 flex items-center justify-between text-sm text-slate-500">
                                <span>Created: {{ $cafe->created_at->format('M d, Y') }}</span>
                                @if($cafe->is_published)
                                    <a href="{{ route('portfolio.show', $cafe->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View Live</a>
                                @endif
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('client.cafes.show', $cafe) }}" class="flex-1 rounded bg-slate-100 px-3 py-2 text-center text-slate-700 hover:bg-slate-200">
                                    Manage
                                </a>
                                <a href="{{ route('client.cafes.edit', $cafe) }}" class="flex-1 rounded bg-blue-50 px-3 py-2 text-center text-blue-700 hover:bg-blue-100">
                                    Edit
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-slate-900">No cafes yet</h3>
                    <p class="mt-1 text-sm text-slate-500">Get started by creating your first cafe portfolio.</p>
                    <div class="mt-6">
                        <a href="{{ route('client.cafes.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Create Your First Cafe
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
