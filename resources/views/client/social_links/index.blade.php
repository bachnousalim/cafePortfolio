@extends('layouts.app')

@section('title', 'Social Links Management - ' . $cafe->name)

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
        <h2 class="text-3xl font-bold text-slate-900">Social Links Management</h2>
        <p class="mt-2 text-slate-600">{{ $cafe->name }}</p>
    </div>

    <!-- Add Social Link Form -->
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-medium text-slate-900">Add New Social Link</h3>
        <form method="POST" action="{{ route('client.social_links.store', $cafe) }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label for="platform" class="block text-sm font-medium text-slate-700">Platform *</label>
                    <select name="platform" id="platform" required class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Platform</option>
                        <option value="facebook">Facebook</option>
                        <option value="instagram">Instagram</option>
                        <option value="twitter">Twitter</option>
                        <option value="linkedin">LinkedIn</option>
                        <option value="youtube">YouTube</option>
                        <option value="tiktok">TikTok</option>
                        <option value="pinterest">Pinterest</option>
                        <option value="snapchat">Snapchat</option>
                        <option value="website">Website</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="url" class="block text-sm font-medium text-slate-700">URL *</label>
                    <input type="url" name="url" id="url" required class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="display_order" class="block text-sm font-medium text-slate-700">Display Order</label>
                    <input type="number" name="display_order" id="display_order" value="0" class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Add Social Link
                </button>
            </div>
        </form>
    </div>

    <!-- Social Links -->
    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-900">Social Links ({{ $cafe->socialLinks->count() }})</h3>
        </div>
        <div class="p-6">
            @if($cafe->socialLinks->count() > 0)
                <div class="space-y-4">
                    @foreach($cafe->socialLinks as $socialLink)
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100">
                                        <span class="font-medium text-slate-600">{{ strtoupper(substr($socialLink->platform, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-slate-900">{{ ucfirst($socialLink->platform) }}</h4>
                                        <a href="{{ $socialLink->url }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800">
                                            {{ $socialLink->url }}
                                        </a>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="button" data-social-link-id="{{ $socialLink->id }}" class="js-toggle-social text-blue-600 hover:text-blue-800">Edit</button>
                                    <form method="POST" action="{{ route('client.social_links.destroy', $socialLink) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Edit Social Link Form (Hidden by default) -->
                            <div id="social-link-form-{{ $socialLink->id }}" class="mt-4 hidden border-t border-slate-200 pt-4">
                                <form method="POST" action="{{ route('client.social_links.update', $socialLink) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                        <div>
                                            <label for="edit_platform_{{ $socialLink->id }}" class="block text-sm font-medium text-slate-700">Platform *</label>
                                            <select name="platform" id="edit_platform_{{ $socialLink->id }}" required class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="facebook" {{ $socialLink->platform === 'facebook' ? 'selected' : '' }}>Facebook</option>
                                                <option value="instagram" {{ $socialLink->platform === 'instagram' ? 'selected' : '' }}>Instagram</option>
                                                <option value="twitter" {{ $socialLink->platform === 'twitter' ? 'selected' : '' }}>Twitter</option>
                                                <option value="linkedin" {{ $socialLink->platform === 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                                <option value="youtube" {{ $socialLink->platform === 'youtube' ? 'selected' : '' }}>YouTube</option>
                                                <option value="tiktok" {{ $socialLink->platform === 'tiktok' ? 'selected' : '' }}>TikTok</option>
                                                <option value="pinterest" {{ $socialLink->platform === 'pinterest' ? 'selected' : '' }}>Pinterest</option>
                                                <option value="snapchat" {{ $socialLink->platform === 'snapchat' ? 'selected' : '' }}>Snapchat</option>
                                                <option value="website" {{ $socialLink->platform === 'website' ? 'selected' : '' }}>Website</option>
                                                <option value="other" {{ $socialLink->platform === 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="edit_url_{{ $socialLink->id }}" class="block text-sm font-medium text-slate-700">URL *</label>
                                            <input type="url" name="url" id="edit_url_{{ $socialLink->id }}" value="{{ $socialLink->url }}" required class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label for="edit_display_order_{{ $socialLink->id }}" class="block text-sm font-medium text-slate-700">Display Order</label>
                                            <input type="number" name="display_order" id="edit_display_order_{{ $socialLink->id }}" value="{{ $socialLink->display_order }}" class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div class="mt-4 flex space-x-2">
                                        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                            Update Social Link
                                        </button>
                                        <button type="button" data-social-link-id="{{ $socialLink->id }}" class="js-toggle-social rounded-md bg-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-400">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-4 text-center text-slate-500">No social links added yet.</p>
            @endif
        </div>
    </div>
</div>

<script>
    function toggleSocialLinkForm(socialLinkId) {
        const form = document.getElementById(`social-link-form-${socialLinkId}`);
        if (form) form.classList.toggle('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-toggle-social').forEach(btn => {
            btn.addEventListener('click', () => toggleSocialLinkForm(btn.getAttribute('data-social-link-id')));
        });
    });
</script>
@endsection
