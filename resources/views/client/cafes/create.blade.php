@extends('layouts.app')

@section('title', 'Create Cafe - Café Portfolio')

@section('content')
<div class="mx-auto max-w-4xl py-8 px-4 sm:px-6 lg:px-8">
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
        <h2 class="text-3xl font-bold text-gray-900">Create New Cafe</h2>
        <p class="mt-2 text-gray-600">Add your cafe information to create a portfolio</p>
    </div>

    <!-- Form -->
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('client.cafes.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Basic Information -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Basic Information</h3>
                </div>

                <div class="md:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Cafe Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Template Selection -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Template Selection</h3>
                </div>

                <div class="md:col-span-2">
                    <label for="template_id" class="mb-2 block text-sm font-medium text-slate-700">Choose Template *</label>
                    <select id="template_id" name="template_id" required
                            class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select a template</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                {{ $template->name }} - {{ $template->description }}
                            </option>
                        @endforeach
                    </select>
                    @error('template_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Information -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Contact Information</h3>
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="website" class="mb-2 block text-sm font-medium text-slate-700">Website</label>
                    <input type="url" id="website" name="website" value="{{ old('website') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('website')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Address</h3>
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="mb-2 block text-sm font-medium text-slate-700">Street Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city" class="mb-2 block text-sm font-medium text-slate-700">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="state" class="mb-2 block text-sm font-medium text-slate-700">State/Province</label>
                    <input type="text" id="state" name="state" value="{{ old('state') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('state')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="zip_code" class="mb-2 block text-sm font-medium text-slate-700">ZIP/Postal Code</label>
                    <input type="text" id="zip_code" name="zip_code" value="{{ old('zip_code') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('zip_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="country" class="mb-2 block text-sm font-medium text-slate-700">Country</label>
                    <input type="text" id="country" name="country" value="{{ old('country') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('country')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Images -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Images</h3>
                </div>

                <div>
                    <label for="logo" class="mb-2 block text-sm font-medium text-slate-700">Logo</label>
                    <input type="file" id="logo" name="logo" accept="image/*"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover_image" class="mb-2 block text-sm font-medium text-slate-700">Cover Image</label>
                    <input type="file" id="cover_image" name="cover_image" accept="image/*"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('cover_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('client.dashboard') }}" class="rounded-md border border-slate-300 px-6 py-2 text-slate-700 transition hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="rounded-md bg-blue-600 px-6 py-2 text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Create Cafe
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
