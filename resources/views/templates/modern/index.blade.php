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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: {{ $template->config['colors']['primary'] ?? '#1F2937' }};
            --color-secondary: {{ $template->config['colors']['secondary'] ?? '#F59E0B' }};
            --color-accent: {{ $template->config['colors']['accent'] ?? '#10B981' }};
            --color-background: {{ $template->config['colors']['background'] ?? '#FFFFFF' }};
            --color-text: {{ $template->config['colors']['text'] ?? '#374151' }};
            --color-text-light: {{ $template->config['colors']['text-light'] ?? '#6B7280' }};
        }
        
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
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
        }
        
        .menu-item:hover {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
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
        
        .stats-card {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
        }
        
        .contact-form input,
        .contact-form textarea {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            color: var(--color-secondary);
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
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    @if($cafe->logo)
                        <img src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}" class="h-12 w-auto">
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gradient">{{ $cafe->name }}</h1>
                        @if($cafe->description)
                            <p class="text-sm text-gray-600 hidden md:block">{{ Str::limit($cafe->description, 60) }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#about" class="nav-link font-medium text-gray-700 hover:text-gray-900">À propos</a>
                    <a href="#menu" class="nav-link font-medium text-gray-700 hover:text-gray-900">Menu</a>
                    <a href="#gallery" class="nav-link font-medium text-gray-700 hover:text-gray-900">Galerie</a>
                    <a href="#contact" class="nav-link font-medium text-gray-700 hover:text-gray-900">Contact</a>
                </nav>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700 hover:text-gray-900" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="py-4 space-y-4">
                    <a href="#about" class="block font-medium text-gray-700 hover:text-gray-900">À propos</a>
                    <a href="#menu" class="block font-medium text-gray-700 hover:text-gray-900">Menu</a>
                    <a href="#gallery" class="block font-medium text-gray-700 hover:text-gray-900">Galerie</a>
                    <a href="#contact" class="block font-medium text-gray-700 hover:text-gray-900">Contact</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-gradient text-white section-padding">
        <div class="container mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <h2 class="text-5xl md:text-6xl font-bold mb-6">Bienvenue chez {{ $cafe->name }}</h2>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">{{ $cafe->description }}</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-utensils mr-2"></i>Voir notre menu
                    </a>
                    <a href="#contact" class="btn-secondary px-8 py-4 rounded-full font-semibold text-lg">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gradient">À propos de nous</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">{{ $cafe->description }}</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in">
                    @if($cafe->cover_image)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $cafe->cover_image) }}" alt="{{ $cafe->name }}" class="rounded-2xl shadow-2xl">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-2xl"></div>
                        </div>
                    @else
                        <div class="bg-gradient-to-br from-gray-200 to-gray-300 h-96 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-coffee text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
                
                <div class="space-y-8">
                    <div class="card p-8">
                        <h3 class="text-2xl font-bold mb-6 text-gradient">
                            <i class="fas fa-clock mr-3"></i>Horaires d'ouverture
                        </h3>
                        @if($cafe->opening_hours)
                            <div class="space-y-3">
                                @foreach($cafe->opening_hours as $day => $hours)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                                        <span class="font-semibold text-gray-700">{{ ucfirst($day) }}</span>
                                        <span class="text-gray-600">{{ $hours }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">Horaires non disponibles</p>
                        @endif
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @if($cafe->phone)
                            <div class="text-center">
                                <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                    <i class="fas fa-phone text-2xl text-gradient"></i>
                                </div>
                                <h4 class="font-semibold mb-2">Téléphone</h4>
                                <p class="text-gray-600">{{ $cafe->phone }}</p>
                            </div>
                        @endif
                        
                        @if($cafe->email)
                            <div class="text-center">
                                <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                    <i class="fas fa-envelope text-2xl text-gradient"></i>
                                </div>
                                <h4 class="font-semibold mb-2">Email</h4>
                                <p class="text-gray-600">{{ $cafe->email }}</p>
                            </div>
                        @endif
                        
                        @if($cafe->address)
                            <div class="text-center">
                                <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
                                    <i class="fas fa-map-marker-alt text-2xl text-gradient"></i>
                                </div>
                                <h4 class="font-semibold mb-2">Adresse</h4>
                                <p class="text-gray-600">{{ $cafe->address }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="section-padding">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gradient">Notre Menu</h2>
                <p class="text-xl text-gray-600">Découvrez nos délicieuses spécialités</p>
            </div>
            
            @if($cafe->menuCategories->count() > 0)
                <div class="grid md:grid-cols-2 gap-8">
                    @foreach($cafe->menuCategories as $category)
                        <div class="card p-8 animate-fade-in">
                            <div class="text-center mb-8">
                                <h3 class="text-3xl font-bold mb-4 text-gradient">{{ $category->name }}</h3>
                                @if($category->description)
                                    <p class="text-gray-600">{{ $category->description }}</p>
                                @endif
                            </div>
                            
                            <div class="space-y-6">
                                @foreach($category->menuItems as $item)
                                    @if($item->is_available)
                                        <div class="menu-item p-4 rounded-lg border border-gray-100">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <h4 class="text-xl font-semibold mb-2">{{ $item->name }}</h4>
                                                    @if($item->description)
                                                        <p class="text-gray-600 text-sm mb-3">{{ $item->description }}</p>
                                                    @endif
                                                    <div class="flex items-center space-x-4">
                                                        <span class="text-2xl font-bold text-gradient">${{ number_format($item->price, 2) }}</span>
                                                        @if($item->is_vegetarian)
                                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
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
            @else
                <div class="text-center py-12">
                    <i class="fas fa-utensils text-6xl text-gray-400 mb-6"></i>
                    <h3 class="text-2xl font-bold mb-4">Menu en cours de préparation</h3>
                    <p class="text-gray-600">Notre menu sera bientôt disponible !</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gradient">Galerie</h2>
                <p class="text-xl text-gray-600">Découvrez l'ambiance de notre café</p>
            </div>
            
            @if($cafe->galleries->count() > 0)
                @foreach($cafe->galleries as $gallery)
                    <div class="mb-12">
                        <h3 class="text-2xl font-bold mb-8 text-center text-gradient">{{ $gallery->name }}</h3>
                        
                        @if($gallery->galleryImages->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                                @foreach($gallery->galleryImages as $image)
                                    <div class="gallery-item card p-2">
                                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title }}" class="w-full h-48 object-cover rounded-lg">
                                        @if($image->title || $image->description)
                                            <div class="p-4">
                                                @if($image->title)
                                                    <h4 class="font-semibold mb-2">{{ $image->title }}</h4>
                                                @endif
                                                @if($image->description)
                                                    <p class="text-sm text-gray-600">{{ $image->description }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="text-center py-12">
                    <i class="fas fa-images text-6xl text-gray-400 mb-6"></i>
                    <h3 class="text-2xl font-bold mb-4">Galerie en cours</h3>
                    <p class="text-gray-600">Nos photos seront bientôt disponibles !</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding hero-gradient text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Contactez-nous</h2>
                <p class="text-xl opacity-90">Venez nous rendre visite ou contactez-nous</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12">
                <div class="animate-slide-in">
                    <h3 class="text-2xl font-bold mb-8">
                        <i class="fas fa-map-marker-alt mr-3"></i>Informations de contact
                    </h3>
                    
                    <div class="space-y-6">
                        @if($cafe->address)
                            <div class="flex items-start space-x-4">
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-map-marker-alt text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-2">Adresse</h4>
                                    <p class="opacity-90">{{ $cafe->address }}</p>
                                    @if($cafe->city || $cafe->state || $cafe->zip_code)
                                        <p class="opacity-90">
                                            {{ $cafe->city }}{{ $cafe->city && ($cafe->state || $cafe->zip_code) ? ',' : '' }}
                                            {{ $cafe->state }} {{ $cafe->zip_code }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($cafe->phone)
                            <div class="flex items-center space-x-4">
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-phone text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-2">Téléphone</h4>
                                    <p class="opacity-90">{{ $cafe->phone }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($cafe->email)
                            <div class="flex items-center space-x-4">
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-envelope text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-2">Email</h4>
                                    <p class="opacity-90">{{ $cafe->email }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($cafe->website)
                            <div class="flex items-center space-x-4">
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-globe text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-2">Site web</h4>
                                    <a href="{{ $cafe->website }}" target="_blank" class="opacity-90 hover:opacity-100 underline">{{ $cafe->website }}</a>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    @if($cafe->socialLinks->count() > 0)
                        <div class="mt-8">
                            <h4 class="font-semibold mb-4">Suivez-nous</h4>
                            <div class="flex space-x-4">
                                @foreach($cafe->socialLinks as $socialLink)
                                    <a href="{{ $socialLink->url }}" target="_blank" class="social-icon bg-white/20 rounded-full p-3 hover:bg-white/30">
                                        <i class="fab fa-{{ strtolower($socialLink->platform) }} text-xl"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="animate-slide-in">
                    <div class="card p-8 text-gray-800">
                        <h3 class="text-2xl font-bold mb-6 text-gradient">Envoyez-nous un message</h3>
                        
                        <form class="contact-form space-y-6">
                            <div>
                                <label for="name" class="block mb-2 font-semibold">Nom complet</label>
                                <input type="text" id="name" class="w-full px-4 py-3 rounded-lg focus:outline-none" placeholder="Votre nom">
                            </div>
                            
                            <div>
                                <label for="email" class="block mb-2 font-semibold">Email</label>
                                <input type="email" id="email" class="w-full px-4 py-3 rounded-lg focus:outline-none" placeholder="Votre email">
                            </div>
                            
                            <div>
                                <label for="subject" class="block mb-2 font-semibold">Sujet</label>
                                <input type="text" id="subject" class="w-full px-4 py-3 rounded-lg focus:outline-none" placeholder="Sujet de votre message">
                            </div>
                            
                            <div>
                                <label for="message" class="block mb-2 font-semibold">Message</label>
                                <textarea id="message" class="w-full px-4 py-3 rounded-lg focus:outline-none" rows="4" placeholder="Votre message"></textarea>
                            </div>
                            
                            <button type="submit" class="btn-primary px-8 py-3 rounded-lg font-semibold w-full">
                                <i class="fas fa-paper-plane mr-2"></i>Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h3 class="text-2xl font-bold mb-4">{{ $cafe->name }}</h3>
                <p class="text-gray-400 mb-6">{{ $cafe->description }}</p>
                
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
                    <p class="text-gray-400">&copy; {{ date('Y') }} {{ $cafe->name }}. Tous droits réservés.</p>
                    <p class="text-gray-500 text-sm mt-2">Propulsé par Cafe Portfolio Platform</p>
                </div>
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

        // Form submission
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Message envoyé ! Nous vous répondrons bientôt.');
        });
    </script>
</body>
</html> 