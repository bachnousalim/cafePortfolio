<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cafe->name }} - Café Portfolio</title>
    <meta name="description" content="{{ $cafe->description }}">
    <meta name="keywords" content="café, restaurant, {{ $cafe->name }}, menu, galerie">
    <meta name="author" content="{{ $cafe->name }}">
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: {{ $template->config['colors']['primary'] ?? '#1F2937' }};
            --color-secondary: {{ $template->config['colors']['secondary'] ?? '#3B82F6' }};
            --color-accent: {{ $template->config['colors']['accent'] ?? '#60A5FA' }};
            --color-background: {{ $template->config['colors']['background'] ?? '#111827' }};
            --color-text: {{ $template->config['colors']['text'] ?? '#F9FAFB' }};
            --color-text-light: {{ $template->config['colors']['text-light'] ?? '#9CA3AF' }};
        }
        
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--color-secondary), var(--color-accent));
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--color-secondary);
            border: 2px solid var(--color-secondary);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: var(--color-secondary);
            color: white;
        }
        
        .card {
            background: #1F2937;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            overflow: hidden;
            border: 1px solid #374151;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        }
        
        .section-padding {
            padding: 4rem 0;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--color-secondary), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-slide-in {
            animation: slideIn 0.8s ease-in-out;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .menu-item {
            transition: all 0.3s ease;
        }
        
        .menu-item:hover {
            background: linear-gradient(135deg, #374151, #4B5563);
        }
        
        .gallery-item {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .gallery-item:hover img {
            transform: scale(1.05);
        }
        
        .gallery-item img {
            transition: all 0.3s ease;
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-secondary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .contact-form input,
        .contact-form textarea {
            border: 2px solid #374151;
            transition: all 0.3s ease;
            background: #1F2937;
            color: white;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-2px);
            color: var(--color-secondary);
        }
        
        .urban-border {
            border: 1px solid #374151;
        }
        
        .urban-shadow {
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
        }
        
        @media (max-width: 768px) {
            .section-padding {
                padding: 3rem 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-black bg-opacity-90 backdrop-blur-sm fixed w-full z-50">
        <div class="max-w-6xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    @if($cafe->logo)
                        <img src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}" class="h-10 w-auto">
                    @endif
                    <div>
                        <h1 class="text-xl font-bold">{{ $cafe->name }}</h1>
                        @if($cafe->description)
                            <p class="text-gray-400 text-xs">{{ Str::limit($cafe->description, 80) }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#about" class="nav-link font-medium text-gray-300 hover:text-white">À propos</a>
                    <a href="#menu" class="nav-link font-medium text-gray-300 hover:text-white">Menu</a>
                    <a href="#gallery" class="nav-link font-medium text-gray-300 hover:text-white">Galerie</a>
                    <a href="#contact" class="nav-link font-medium text-gray-300 hover:text-white">Contact</a>
                </nav>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-300 hover:text-white" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="py-4 space-y-4">
                    <a href="#about" class="block font-medium text-gray-300 hover:text-white">À propos</a>
                    <a href="#menu" class="block font-medium text-gray-300 hover:text-white">Menu</a>
                    <a href="#gallery" class="block font-medium text-gray-300 hover:text-white">Galerie</a>
                    <a href="#contact" class="block font-medium text-gray-300 hover:text-white">Contact</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    @if($cafe->cover_image)
    <section class="relative h-screen bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $cafe->cover_image) }}')">
        <div class="absolute inset-0 bg-black bg-opacity-60"></div>
        <div class="relative h-full flex items-center justify-center">
            <div class="text-center">
                <h2 class="text-6xl md:text-7xl font-bold mb-6">{{ $cafe->name }}</h2>
                @if($cafe->description)
                    <p class="text-xl max-w-2xl mx-auto mb-8">{{ $cafe->description }}</p>
                @endif
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-utensils mr-2"></i>Découvrir notre menu
                    </a>
                    <a href="#contact" class="btn-secondary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @else
    <section class="hero-gradient text-white section-padding min-h-screen flex items-center">
        <div class="container mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <h2 class="text-6xl md:text-7xl font-bold mb-6">{{ $cafe->name }}</h2>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">{{ $cafe->description }}</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-utensils mr-2"></i>Découvrir notre menu
                    </a>
                    <a href="#contact" class="btn-secondary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-900">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-bold mb-6">À propos de {{ $cafe->name }}</h3>
                <p class="text-xl text-gray-400 max-w-3xl mx-auto">{{ $cafe->description }}</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in">
                    <div class="space-y-6">
                        @if($cafe->description)
                            <p class="text-gray-300 text-lg leading-relaxed mb-6">{{ $cafe->description }}</p>
                        @endif
                        
                        <div class="space-y-4">
                            @if($cafe->phone)
                                <div class="flex items-center">
                                    <div class="bg-blue-900 rounded-full p-3 mr-4">
                                        <i class="fas fa-phone text-xl text-blue-400"></i>
                                    </div>
                                    <span class="text-gray-300 font-medium">{{ $cafe->phone }}</span>
                                </div>
                            @endif
                            
                            @if($cafe->email)
                                <div class="flex items-center">
                                    <div class="bg-blue-900 rounded-full p-3 mr-4">
                                        <i class="fas fa-envelope text-xl text-blue-400"></i>
                                    </div>
                                    <span class="text-gray-300 font-medium">{{ $cafe->email }}</span>
                                </div>
                            @endif
                            
                            @if($cafe->address)
                                <div class="flex items-start">
                                    <div class="bg-blue-900 rounded-full p-3 mr-4 mt-1">
                                        <i class="fas fa-map-marker-alt text-xl text-blue-400"></i>
                                    </div>
                                    <div class="text-gray-300 font-medium">
                                        <p>{{ $cafe->address }}</p>
                                        @if($cafe->city || $cafe->state)
                                            <p>{{ $cafe->city }}{{ $cafe->city && $cafe->state ? ',' : '' }} {{ $cafe->state }} {{ $cafe->zip_code }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card p-8 urban-shadow">
                    <h4 class="text-xl font-bold text-white mb-6">Horaires d'ouverture</h4>
                    @if($cafe->opening_hours)
                        <div class="space-y-3">
                            @foreach($cafe->opening_hours as $day => $hours)
                                <div class="flex justify-between border-b border-gray-700 pb-2 last:border-b-0">
                                    <span class="font-medium text-gray-300">{{ ucfirst($day) }}</span>
                                    <span class="text-gray-400">{{ $hours }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400">Horaires non disponibles</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    @if($cafe->menuCategories->count() > 0)
    <section id="menu" class="section-padding bg-black">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-bold mb-6">Notre Menu</h3>
                <p class="text-xl text-gray-400">Découvrez nos délicieuses spécialités</p>
            </div>
            
            @foreach($cafe->menuCategories as $category)
                <div class="mb-16">
                    <div class="text-center mb-8">
                        <h4 class="text-2xl font-bold mb-4">{{ $category->name }}</h4>
                        @if($category->description)
                            <p class="text-gray-400">{{ $category->description }}</p>
                        @endif
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-8">
                        @foreach($category->menuItems as $item)
                            @if($item->is_available)
                                <div class="card p-6 menu-item">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h5 class="font-semibold text-white mb-2">{{ $item->name }}</h5>
                                            @if($item->description)
                                                <p class="text-gray-400 text-sm mb-3">{{ $item->description }}</p>
                                            @endif
                                            <div class="flex items-center space-x-4">
                                                <span class="text-xl font-bold text-blue-400">${{ number_format($item->price, 2) }}</span>
                                                @if($item->is_vegetarian)
                                                    <span class="bg-green-900 text-green-300 px-2 py-1 rounded-full text-xs font-medium">
                                                        <i class="fas fa-leaf mr-1"></i>Végétarien
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($item->hasImage('image'))
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-20 h-20 object-cover rounded-lg ml-4">
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @else
    <section id="menu" class="section-padding bg-black">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <i class="fas fa-utensils text-6xl text-blue-400 mb-6"></i>
                <h3 class="text-4xl font-bold mb-4">Menu en cours de préparation</h3>
                <p class="text-gray-400">Notre menu sera bientôt disponible !</p>
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery Section -->
    @if($cafe->galleries->count() > 0)
    <section id="gallery" class="section-padding bg-gray-900">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-bold mb-6">Galerie</h3>
                <p class="text-xl text-gray-400">Découvrez l'ambiance de notre café</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($cafe->galleries as $gallery)
                    @foreach($gallery->galleryImages as $image)
                        <div class="gallery-item card p-2">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?? 'Gallery Image' }}" class="w-full h-48 object-cover rounded-lg">
                            @if($image->title || $image->description)
                                <div class="p-4">
                                    @if($image->title)
                                        <h4 class="font-semibold mb-2 text-white">{{ $image->title }}</h4>
                                    @endif
                                    @if($image->description)
                                        <p class="text-sm text-gray-400">{{ $image->description }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
    @else
    <section id="gallery" class="section-padding bg-gray-900">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <i class="fas fa-images text-6xl text-blue-400 mb-6"></i>
                <h3 class="text-4xl font-bold mb-4">Galerie en cours</h3>
                <p class="text-gray-400">Nos photos seront bientôt disponibles !</p>
            </div>
        </div>
    </section>
    @endif

    <!-- Contact Section -->
    <section id="contact" class="section-padding hero-gradient text-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-bold mb-6">Contactez-nous</h3>
                <p class="text-xl opacity-90">Venez nous rendre visite</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                @if($cafe->address)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl"></i>
                    </div>
                    <h4 class="font-semibold mb-2">Adresse</h4>
                    <p class="text-gray-200">{{ $cafe->address }}</p>
                    <p class="text-gray-200">{{ $cafe->city }}{{ $cafe->city && $cafe->state ? ',' : '' }} {{ $cafe->state }} {{ $cafe->zip_code }}</p>
                </div>
                @endif
                
                @if($cafe->phone)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-2xl"></i>
                    </div>
                    <h4 class="font-semibold mb-2">Téléphone</h4>
                    <p class="text-gray-200">{{ $cafe->phone }}</p>
                </div>
                @endif
                
                @if($cafe->email)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <h4 class="font-semibold mb-2">Email</h4>
                    <p class="text-gray-200">{{ $cafe->email }}</p>
                </div>
                @endif
            </div>
            
            @if($cafe->socialLinks->count() > 0)
                <div class="text-center mt-12">
                    <h4 class="text-xl font-semibold mb-6">Suivez-nous</h4>
                    <div class="flex justify-center space-x-6">
                        @foreach($cafe->socialLinks as $socialLink)
                            <a href="{{ $socialLink->url }}" target="_blank" class="social-icon bg-white/20 rounded-full p-4 hover:bg-white/30">
                                <i class="fab fa-{{ strtolower($socialLink->platform) }} text-xl"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-950 text-gray-400 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold mb-4">{{ $cafe->name }}</h3>
            <p class="text-gray-500 mb-6">{{ $cafe->description }}</p>
            
            <div class="flex justify-center space-x-6 mb-8">
                @if($cafe->phone)
                    <a href="tel:{{ $cafe->phone }}" class="social-icon">
                        <i class="fas fa-phone text-xl"></i>
                    </a>
                @endif
                @if($cafe->email)
                    <a href="mailto:{{ $cafe->email }}" class="social-icon">
                        <i class="fas fa-envelope text-xl"></i>
                    </a>
                @endif
                @if($cafe->website)
                    <a href="{{ $cafe->website }}" target="_blank" class="social-icon">
                        <i class="fas fa-globe text-xl"></i>
                    </a>
                @endif
            </div>
            
            <div class="border-t border-gray-800 pt-8">
                <p>&copy; {{ date('Y') }} {{ $cafe->name }}. Tous droits réservés.</p>
                <p class="text-gray-600 text-sm mt-2">Propulsé par Cafe Portfolio Platform</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe all sections
        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });
    </script>
</body>
</html> 