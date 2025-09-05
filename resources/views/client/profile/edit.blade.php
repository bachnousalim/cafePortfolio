@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div id="profile-root" class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8" data-has-errors="{{ $errors->any() ? '1' : '0' }}" data-has-status="{{ session('status') ? '1' : '0' }}">
    <!-- Header -->
    <div class="mb-6 rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <!-- Avatar (initiales) -->
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl font-semibold text-white">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h1>
                    <div class="mt-1 text-sm text-gray-600">{{ $user->email }}</div>
                    <div class="mt-1 text-xs text-gray-500">Membre depuis {{ optional($user->created_at)->format('d/m/Y') }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('client.dashboard') }}" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fa-solid fa-gauge mr-2"></i> Tableau de bord
                </a>
                <button type="button" id="toggle-settings" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white shadow hover:bg-blue-700">
                    <i class="fa-solid fa-gear mr-2"></i> Paramètres
                </button>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">
            <div class="font-medium mb-1">Veuillez corriger les erreurs suivantes :</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Colonne gauche : Aperçu -->
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Aperçu</h2>
                <dl class="divide-y divide-gray-100">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm text-gray-600">Nom</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm text-gray-600">E-mail</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $user->email }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm text-gray-600">Depuis</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ optional($user->created_at)->format('d/m/Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Colonne droite : Paramètres (formulaire masqué par défaut) -->
        <div class="lg:col-span-2">
            <div id="settings-panel" class="hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-6 text-base font-semibold text-gray-900">Modifier le profil</h2>
                <form method="POST" action="{{ route('client.profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">Sécurité</h3>
                                <p class="text-xs text-gray-500">Changez votre mot de passe si nécessaire.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                                <input id="password" name="password" type="password" autocomplete="new-password"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                <p class="mt-1 text-xs text-gray-500">Laissez vide pour conserver le mot de passe actuel.</p>
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button type="button" id="cancel-settings" class="rounded-md border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const panel = document.getElementById('settings-panel');
        const openBtn = document.getElementById('toggle-settings');
        const cancelBtn = document.getElementById('cancel-settings');
    const root = document.getElementById('profile-root');

        function openPanel() {
            panel?.classList.remove('hidden');
            // scroll into view for better UX
            panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        function closePanel() {
            panel?.classList.add('hidden');
        }

        openBtn?.addEventListener('click', openPanel);
        cancelBtn?.addEventListener('click', closePanel);

    // Read state flags from data attributes
    const hasErrors = root?.dataset.hasErrors === '1';
    const hasStatus = root?.dataset.hasStatus === '1';
    if (hasErrors) openPanel();
    if (hasStatus) closePanel();
    });
    </script>
@endpush
@endsection
