<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentification') · Cafe Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        :root { --brand:#0ea5e9; }
        body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', sans-serif; }
    </style>
    @stack('head')
    @yield('head')

    <!-- Optional basic theme colors for inputs focus -->
    <style>
        .focus-brand:focus { outline: none; box-shadow: 0 0 0 3px rgba(14,165,233,0.3); border-color: var(--brand); }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Visual / brand side -->
    <div class="hidden lg:flex relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-sky-700 via-sky-600 to-cyan-500"></div>
        <!-- Subtle dark overlay to increase text contrast over the gradient -->
        <div class="absolute inset-0 bg-black bg-opacity-15"></div>
            <div class="absolute inset-0 opacity-20" aria-hidden="true">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)"/>
                </svg>
            </div>
            <div class="relative z-10 flex flex-col justify-between w-full p-12 text-white">
                <div>
                    <div class="flex items-center space-x-3">
                        <span class="h-10 w-10 rounded-lg bg-white/10 backdrop-blur flex items-center justify-center text-2xl">☕</span>
                        <span class="text-2xl font-semibold tracking-tight">Cafe Portfolio</span>
                    </div>
                </div>
                <div>
            <h2 class="text-4xl font-bold leading-tight text-white">Une expérience raffinée pour votre café</h2>
            <p class="mt-4 text-white max-w-md">Gérez votre présence en ligne, vos menus et votre galerie avec simplicité et élégance.</p>
                </div>
                <div class="text-white/70 text-sm">© {{ date('Y') }} Cafe Portfolio · Tous droits réservés</div>
            </div>
        </div>

        <!-- Auth content side -->
        <div class="flex items-center justify-center py-12 px-6">
            <main class="w-full max-w-md">
                <div class="mb-8 lg:hidden flex items-center space-x-3 justify-center">
                    <span class="h-10 w-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-2xl">☕</span>
                    <span class="text-2xl font-semibold text-gray-900">Cafe Portfolio</span>
                </div>
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
    @yield('scripts')

</body>
</html>
