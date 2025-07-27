<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Links Management - {{ $cafe->name }}</title>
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

    <div class="max-w-4xl mx-auto py-6 px-4">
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
            <h2 class="text-3xl font-bold text-gray-800">Social Links Management</h2>
            <p class="text-gray-600 mt-2">{{ $cafe->name }}</p>
        </div>

        <!-- Add Social Link Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Add New Social Link</h3>
            <form method="POST" action="{{ route('client.social_links.store', $cafe) }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="platform" class="block text-sm font-medium text-gray-700">Platform *</label>
                        <select name="platform" id="platform" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                        <label for="url" class="block text-sm font-medium text-gray-700">URL *</label>
                        <input type="url" name="url" id="url" required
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
                        Add Social Link
                    </button>
                </div>
            </form>
        </div>

        <!-- Social Links -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Social Links ({{ $cafe->socialLinks->count() }})</h3>
            </div>
            <div class="p-6">
                @if($cafe->socialLinks->count() > 0)
                    <div class="space-y-4">
                        @foreach($cafe->socialLinks as $socialLink)
                            <div class="border rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                            <span class="text-gray-600 font-medium">{{ strtoupper(substr($socialLink->platform, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800">{{ ucfirst($socialLink->platform) }}</h4>
                                            <a href="{{ $socialLink->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                                {{ $socialLink->url }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="toggleSocialLinkForm({{ $socialLink->id }})" 
                                                class="text-blue-600 hover:text-blue-800">Edit</button>
                                        <form method="POST" action="{{ route('client.social_links.destroy', $socialLink) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                    class="text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Edit Social Link Form (Hidden by default) -->
                                <div id="social-link-form-{{ $socialLink->id }}" class="hidden mt-4 pt-4 border-t border-gray-200">
                                    <form method="POST" action="{{ route('client.social_links.update', $socialLink) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <label for="edit_platform_{{ $socialLink->id }}" class="block text-sm font-medium text-gray-700">Platform *</label>
                                                <select name="platform" id="edit_platform_{{ $socialLink->id }}" required
                                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                                                <label for="edit_url_{{ $socialLink->id }}" class="block text-sm font-medium text-gray-700">URL *</label>
                                                <input type="url" name="url" id="edit_url_{{ $socialLink->id }}" value="{{ $socialLink->url }}" required
                                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label for="edit_display_order_{{ $socialLink->id }}" class="block text-sm font-medium text-gray-700">Display Order</label>
                                                <input type="number" name="display_order" id="edit_display_order_{{ $socialLink->id }}" value="{{ $socialLink->display_order }}"
                                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                        </div>
                                        <div class="mt-4 flex space-x-2">
                                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                                Update Social Link
                                            </button>
                                            <button type="button" onclick="toggleSocialLinkForm({{ $socialLink->id }})" 
                                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                                Cancel
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No social links added yet.</p>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleSocialLinkForm(socialLinkId) {
            const form = document.getElementById(`social-link-form-${socialLinkId}`);
            form.classList.toggle('hidden');
        }
    </script>
</body>
</html> 