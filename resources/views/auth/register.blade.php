@extends('layouts.auth')

@section('title', 'Créer un compte')

@section('content')
    <div class="bg-white shadow-xl rounded-2xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl sm:text-3xl font-semibold text-gray-900">Créer votre compte</h1>
            <p class="text-gray-600 mt-2">Rejoignez la plateforme Cafe Portfolio</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus-brand transition bg-white"
                       placeholder="Jane Doe">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Adresse e‑mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus-brand transition bg-white"
                       placeholder="vous@exemple.com">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Numéro de téléphone (optionnel)</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus-brand transition bg-white"
                       placeholder="+33 6 12 34 56 78">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus-brand transition bg-white"
                       placeholder="••••••••">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus-brand transition bg-white"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                <span>Créer le compte</span>
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="text-blue-700 hover:text-blue-600 font-medium">Se connecter</a>
            </p>
        </div>
    </div>
@endsection
