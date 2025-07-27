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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: {{ $template->config['colors']['primary'] ?? '#2C3E50' }};
            --color-secondary: {{ $template->config['colors']['secondary'] ?? '#E67E22' }};
            --color-accent: {{ $template->config['colors']['accent'] ?? '#27AE60' }};
            --color-background: {{ $template->config['colors']['background'] ?? '#FFFFFF' }};
            --color-text: {{ $template->config['colors']['text'] ?? '#2C3E50' }};
            --color-text-light: {{ $template->config['colors']['text-light'] ?? '#7F8C8D' }};
        }
        
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', serif;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: var(--color-primary);
            color: white;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            border: 1px solid #f8f9fa;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        }
        
        .section-padding {
            padding: 5rem 0;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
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
            border-bottom: 1px solid #f8f9fa;
        }
        
        .menu-item:hover {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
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
            bottom: -5px;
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
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(230, 126, 34, 0.1);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            color: var(--color-secondary);
        }
        
        .elegant-border {
            border: 1px solid #e9ecef;
        }
        
        .elegant-shadow {
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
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
    <header class="bg-white elegant-border sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    @if($cafe->logo)
                        <img src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}" class="h-16 w-auto">
                    @endif
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">{{ $cafe->name }}</h1>
                        @if($cafe->description)
                            <p class="text-gray-600 text-sm font-light">{{ Str::limit($cafe->description, 120) }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#about" class="nav-link font-light text-gray-700 hover:text-gray-900">À propos</a>
                    <a href="#menu" class="nav-link font-light text-gray-700 hover:text-gray-900">Menu</a>
                    <a href="#gallery" class="nav-link font-light text-gray-700 hover:text-gray-900">Galerie</a>
                    <a href="#contact" class="nav-link font-light text-gray-700 hover:text-gray-900">Contact</a>
                </nav>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700 hover:text-gray-900" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="py-4 space-y-4">
                    <a href="#about" class="block font-light text-gray-700 hover:text-gray-900">À propos</a>
                    <a href="#menu" class="block font-light text-gray-700 hover:text-gray-900">Menu</a>
                    <a href="#gallery" class="block font-light text-gray-700 hover:text-gray-900">Galerie</a>
                    <a href="#contact" class="block font-light text-gray-700 hover:text-gray-900">Contact</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    @if($cafe->cover_image)
    <section class="relative h-screen hero-image" style="background-image: url('{{ asset('storage/' . $cafe->cover_image) }}')">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative h-full flex items-center justify-center">
            <div class="text-center text-white">
                <h2 class="text-6xl md:text-7xl font-light mb-6">{{ $cafe->name }}</h2>
                @if($cafe->description)
                    <p class="text-xl max-w-2xl mx-auto font-light">{{ $cafe->description }}</p>
                @endif
            </div>
        </div>
    </section>
    @else
    <section class="hero-gradient text-white section-padding">
        <div class="container mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <h2 class="text-6xl md:text-7xl font-light mb-6">{{ $cafe->name }}</h2>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-light">{{ $cafe->description }}</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-8 py-4 rounded-full font-medium text-lg">
                        <i class="fas fa-utensils mr-2"></i>Découvrir notre menu
                    </a>
                    <a href="#contact" class="btn-secondary px-8 py-4 rounded-full font-medium text-lg">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-light text-gray-800 mb-6">À propos de {{ $cafe->name }}</h3>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-light">{{ $cafe->description }}</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="animate-slide-in">
                    <div class="space-y-8">
                        @if($cafe->description)
                            <p class="text-gray-700 text-lg leading-relaxed mb-8 font-light">{{ $cafe->description }}</p>
                        @endif
                        
                        <div class="space-y-6">
                            @if($cafe->phone)
                                <div class="flex items-center">
                                    <div class="bg-white rounded-full p-3 mr-4 elegant-shadow">
                                        <i class="fas fa-phone text-xl text-gray-600"></i>
                                    </div>
                                    <span class="text-gray-700 font-light">{{ $cafe->phone }}</span>
                                </div>
                            @endif
                            
                            @if($cafe->email)
                                <div class="flex items-center">
                                    <div class="bg-white rounded-full p-3 mr-4 elegant-shadow">
                                        <i class="fas fa-envelope text-xl text-gray-600"></i>
                                    </div>
                                    <span class="text-gray-700 font-light">{{ $cafe->email }}</span>
                                </div>
                            @endif
                            
                            @if($cafe->address)
                                <div class="flex items-start">
                                    <div class="bg-white rounded-full p-3 mr-4 mt-1 elegant-shadow">
                                        <i class="fas fa-map-marker-alt text-xl text-gray-600"></i>
                                    </div>
                                    <div class="text-gray-700 font-light">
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
                
                <div class="card p-10 elegant-shadow">
                    <h4 class="text-2xl font-light text-gray-800 mb-6">Horaires d'ouverture</h4>
                    @if($cafe->opening_hours)
                        <div class="space-y-4">
                            @foreach($cafe->opening_hours as $day => $hours)
                                <div class="flex justify-between border-b border-gray-100 pb-3 last:border-b-0">
                                    <span class="font-medium text-gray-700">{{ ucfirst($day) }}</span>
                                    <span class="text-gray-600 font-light">{{ $hours }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600 font-light">Horaires non disponibles</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    @if($cafe->menuCategories->count() > 0)
    <section id="menu" class="section-padding bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-light text-gray-800 mb-6">Notre Menu</h3>
                <p class="text-xl text-gray-600 font-light">Découvrez nos délicieuses spécialités</p>
            </div>
            
            @foreach($cafe->menuCategories as $category)
                <div class="mb-20">
                    <div class="text-center mb-12">
                        <h4 class="text-3xl font-light text-gray-800 mb-4">{{ $category->name }}</h4>
                        @if($category->description)
                            <p class="text-gray-600 font-light">{{ $category->description }}</p>
                        @endif
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-12">
                        @foreach($category->menuItems as $item)
                            @if($item->is_available)
                                <div class="menu-item pb-8">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h5 class="text-xl font-medium text-gray-800 mb-3">{{ $item->name }}</h5>
                                            @if($item->description)
                                                <p class="text-gray-600 text-sm mb-4 font-light">{{ $item->description }}</p>
                                            @endif
                                            <div class="flex items-center space-x-4">
                                                <span class="text-xl font-medium text-gray-800">${{ number_format($item->price, 2) }}</span>
                                                @if($item->is_vegetarian)
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">
                                                        <i class="fas fa-leaf mr-1"></i>Végétarien
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($item->hasImage('image'))
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-24 h-24 object-cover rounded-lg ml-6">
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
    <section id="menu" class="section-padding bg-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <i class="fas fa-utensils text-6xl text-gray-400 mb-6"></i>
                <h3 class="text-3xl font-light text-gray-800 mb-4">Menu en cours de préparation</h3>
                <p class="text-gray-600 font-light">Notre menu sera bientôt disponible !</p>
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery Section -->
    @if($cafe->galleries->count() > 0)
    <section id="gallery" class="section-padding bg-gray-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-light text-gray-800 mb-6">Galerie</h3>
                <p class="text-xl text-gray-600 font-light">Découvrez l'ambiance de notre café</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($cafe->galleries as $gallery)
                    @foreach($gallery->galleryImages as $image)
                        <div class="gallery-item card p-2">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title ?? 'Gallery Image' }}" class="w-full h-48 object-cover rounded-lg">
                            @if($image->title || $image->description)
                                <div class="p-4">
                                    @if($image->title)
                                        <h4 class="font-medium mb-2">{{ $image->title }}</h4>
                                    @endif
                                    @if($image->description)
                                        <p class="text-sm text-gray-600 font-light">{{ $image->description }}</p>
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
    <section id="gallery" class="section-padding bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <i class="fas fa-images text-6xl text-gray-400 mb-6"></i>
                <h3 class="text-3xl font-light text-gray-800 mb-4">Galerie en cours</h3>
                <p class="text-gray-600 font-light">Nos photos seront bientôt disponibles !</p>
            </div>
        </div>
    </section>
    @endif

    <!-- Contact Section -->
    <section id="contact" class="section-padding hero-gradient text-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h3 class="text-4xl md:text-5xl font-light mb-6">Contactez-nous</h3>
                <p class="text-xl opacity-90 font-light">Venez nous rendre visite ou contactez-nous</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12">
                @if($cafe->address)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-map-marker-alt text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-medium mb-4">Adresse</h4>
                    <p class="text-gray-300 font-light">{{ $cafe->address }}</p>
                    <p class="text-gray-300 font-light">{{ $cafe->city }}{{ $cafe->city && $cafe->state ? ',' : '' }} {{ $cafe->state }} {{ $cafe->zip_code }}</p>
                </div>
                @endif
                
                @if($cafe->phone)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-phone text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-medium mb-4">Téléphone</h4>
                    <p class="text-gray-300 font-light">{{ $cafe->phone }}</p>
                </div>
                @endif
                
                @if($cafe->email)
                <div class="text-center">
                    <div class="bg-white/20 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-medium mb-4">Email</h4>
                    <p class="text-gray-300 font-light">{{ $cafe->email }}</p>
                </div>
                @endif
            </div>
            
            @if($cafe->socialLinks->count() > 0)
                <div class="text-center mt-12">
                    <h4 class="text-xl font-medium mb-6">Suivez-nous</h4>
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
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h3 class="text-2xl font-light mb-4">{{ $cafe->name }}</h3>
            <p class="text-gray-500 mb-6 font-light">{{ $cafe->description }}</p>
            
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
                <p class="font-light">&copy; {{ date('Y') }} {{ $cafe->name }}. Tous droits réservés.</p>
                <p class="text-gray-500 text-sm mt-2 font-light">Propulsé par Cafe Portfolio Platform</p>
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