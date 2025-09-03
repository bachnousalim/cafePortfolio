@extends('layouts.app')

@section('title', 'Edit ' . $cafe->name . ' - Client Dashboard')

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
        <h2 class="text-3xl font-bold text-gray-900">Edit {{ $cafe->name }}</h2>
        <p class="mt-2 text-gray-600">Update your cafe information</p>
    </div>

    <!-- Edit Form -->
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('client.cafes.update', $cafe->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Basic Information -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Basic Information</h3>
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Cafe Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $cafe->name) }}" required
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $cafe->phone) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $cafe->email) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="website" class="block text-sm font-medium text-slate-700">Website</label>
                    <input type="url" name="website" id="website" value="{{ old('website', $cafe->website) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('website')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Template Selector -->
                <div>
                    <label for="template_id" class="block text-sm font-medium text-slate-700">Template</label>
                    <select name="template_id" id="template_id"
                            class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}"
                                {{ $cafe->activeTemplate() && $cafe->activeTemplate()->id == $template->id ? 'selected' : '' }}>
                                {{ $template->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('template_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $cafe->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address Information -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Address Information</h3>
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-slate-700">Address</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $cafe->address) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">City</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $cafe->city) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="state" class="block text-sm font-medium text-slate-700">State</label>
                    <input type="text" name="state" id="state" value="{{ old('state', $cafe->state) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('state')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="zip_code" class="block text-sm font-medium text-slate-700">ZIP Code</label>
                    <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code', $cafe->zip_code) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('zip_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="country" class="block text-sm font-medium text-slate-700">Country</label>
                    <input type="text" name="country" id="country" value="{{ old('country', $cafe->country) }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('country')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Opening Hours -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Opening Hours</h3>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @php
                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            $openingHours = $cafe->opening_hours ?? [];
                        @endphp
                        @foreach($days as $day)
                            <div>
                                <label for="opening_hours_{{ $day }}" class="block text-sm font-medium text-slate-700">{{ ucfirst($day) }}</label>
                                <input type="text" name="opening_hours[{{ $day }}]" id="opening_hours_{{ $day }}"
                                       value="{{ old("opening_hours.$day", $openingHours[$day] ?? '') }}"
                                       placeholder="e.g., 9:00 AM - 5:00 PM"
                                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Images -->
                <div class="md:col-span-2">
                    <h3 class="mb-4 text-lg font-medium text-slate-900">Images</h3>
                </div>

                <div>
                    <label for="logo" class="block text-sm font-medium text-slate-700">Logo</label>
                    @if($cafe->logo)
                        <div class="mb-2 mt-2">
                            <img src="{{ $cafe->getImageUrl('logo') }}" alt="Current logo" class="h-20 w-auto">
                        </div>
                    @endif
                    <input type="file" name="logo" id="logo" accept="image/*"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover_image" class="block text-sm font-medium text-slate-700">Cover Image</label>
                    @if($cafe->cover_image)
                        <div class="mb-2 mt-2">
                            <img src="{{ $cafe->getImageUrl('cover_image') }}" alt="Current cover image" class="h-20 w-auto">
                        </div>
                    @endif
                    <input type="file" name="cover_image" id="cover_image" accept="image/*"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('cover_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('client.cafes.show', $cafe) }}"
                   class="rounded-md border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Update Cafe
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
