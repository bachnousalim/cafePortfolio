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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: {{ $template->config['colors']['primary'] ?? '#1F2937' }};
            --color-secondary: {{ $template->config['colors']['secondary'] ?? '#6B7280' }};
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
        
        .btn-primary {
            background: var(--color-primary);
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--color-primary);
            border: 1px solid var(--color-primary);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: var(--color-primary);
            color: white;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .section-padding {
            padding: 4rem 0;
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
        
        .menu-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .menu-item:hover {
            background: #f9fafb;
        }
        
        .gallery-item {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .gallery-item:hover img {
            transform: scale(1.02);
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
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--color-primary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .contact-form input,
        .contact-form textarea {
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(31, 41, 55, 0.1);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-2px);
            color: var(--color-primary);
        }
        
        .hero-image {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    @if($cafe->logo)
                        <img src="{{ asset('storage/' . $cafe->logo) }}" alt="{{ $cafe->name }}" class="h-12 w-auto">
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $cafe->name }}</h1>
                        <!-- @if($cafe->description)
                            <p class="text-sm text-gray-600 hidden md:block">{{ Str::limit($cafe->description, 60) }}</p>
                        @endif -->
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
    @if($cafe->cover_image)
    <section class="relative h-96 hero-image" style="background-image: url('{{ asset("storage/" . $cafe->cover_image) }}')">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative h-full flex items-center justify-center">
            <div class="text-center text-white">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">{{ $cafe->name }}</h2>
                <!-- <p class="text-lg md:text-xl opacity-90">{{ $cafe->description }}</p> -->
                 <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-utensils mr-2"></i>Voir le menu
                    </a>
                    <a href="#contact" class="btn-primary px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @else
    <section class="section-padding bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900">{{ $cafe->name }}</h2>
                <!-- <p class="text-xl text-gray-600 mb-8">{{ $cafe->description }}</p> -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#menu" class="btn-primary px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-utensils mr-2"></i>Voir le menu
                    </a>
                    <a href="#contact" class="btn-secondary px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-phone mr-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="max-w-3xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-3xl font-bold text-gray-900 mb-6">À propos</h3>
                @if($cafe->description)
                    <p class="text-lg text-gray-600 leading-relaxed">{{ $cafe->description }}</p>
                @endif
            </div>
            
            <!-- <div class="grid md:grid-cols-3 gap-8">
                @if($cafe->phone)
                <div class="text-center">
                    <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-xl text-gray-700"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Téléphone</h4>
                    <p class="text-gray-600">{{ $cafe->phone }}</p>
                </div>
                @endif
                
                @if($cafe->email)
                <div class="text-center">
                    <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-xl text-gray-700"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Email</h4>
                    <p class="text-gray-600">{{ $cafe->email }}</p>
                </div>
                @endif
                
                @if($cafe->address)
                <div class="text-center">
                    <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-xl text-gray-700"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Adresse</h4>
                    <p class="text-gray-600">{{ $cafe->address }}</p>
                    <p class="text-gray-600">{{ $cafe->city }}{{ $cafe->city && $cafe->state ? ',' : '' }} {{ $cafe->state }} {{ $cafe->zip_code }}</p>
                </div>
                @endif
            </div> -->
        </div>
    </section>

    <!-- Menu Section -->
    @if($cafe->menuCategories->count() > 0)
    <section id="menu" class="section-padding bg-gray-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12 animate-fade-in">
                <h3 class="text-3xl font-bold text-gray-900 mb-6">Menu</h3>
                <p class="text-lg text-gray-600">Découvrez nos spécialités</p>
            </div>
            
            @foreach($cafe->menuCategories as $category)
                <div class="mb-16">
                    <div class="text-center mb-8">
                        <h4 class="text-2xl font-bold text-gray-900 mb-4">{{ $category->name }}</h4>
                        @if($category->description)
                            <p class="text-gray-600">{{ $category->description }}</p>
                        @endif
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($category->menuItems as $item)
                            @if($item->is_available)
                                <div class="card p-6 menu-item">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <h5 class="font-semibold text-gray-900 mb-2">{{ $item->name }}</h5>
                                            @if($item->description)
                                                <p class="text-gray-600 text-sm mb-3">{{ $item->description }}</p>
                                            @endif
                                            <div class="flex items-center space-x-4">
                                                <span class="text-xl font-bold text-gray-900">${{ number_format($item->price, 2) }}</span>
                                                @if($item->is_vegetarian)
                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                                                        <i class="fas fa-leaf mr-1"></i>Végétarien
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($item->hasImage('image'))
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-16 h-16 object-cover rounded-lg ml-4">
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
    @endif

    <!-- Gallery Section -->
    @if($cafe->galleries->count() > 0)
        <section id="gallery" class="section-padding">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center mb-12 animate-fade-in">
                    <h3 class="text-3xl font-bold text-gray-900 mb-6">Galerie</h3>
                    <p class="text-lg text-gray-600">Découvrez l'ambiance de notre café</p>
                </div>

                <div class="flex justify-center">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($cafe->galleries as $gallery)
                            @foreach($gallery->galleryImages as $image)
                                <div class="gallery-item card p-2">
                                    <img src="{{ asset('storage/' . $image->image) }}" 
                                        alt="{{ $image->title ?? 'Gallery Image' }}" 
                                        class="w-full h-64 object-cover rounded-lg">
                                    @if($image->title || $image->description)
                                        <div class="p-4 text-center">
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
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif 



    <!-- Hours Section -->
    @if($cafe->opening_hours)
    <section class="section-padding bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <div class="animate-fade-in">
                <h3 class="text-3xl font-bold text-gray-900 mb-8">Horaires d'ouverture</h3>
                <div class="card p-8">
                    <div class="space-y-4">
                        @foreach($cafe->opening_hours as $day => $hours)
                            <div class="flex justify-between items-center py-3 border-b border-gray-100 last:border-b-0">
                                <span class="font-medium text-gray-900">{{ ucfirst($day) }}</span>
                                <span class="text-gray-600">{{ $hours }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Contact Section -->
    <section id="contact" class="section-padding">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12 animate-fade-in">
            <h3 class="text-3xl font-bold text-gray-900 mb-6">Contactez-nous</h3>
            <p class="text-lg text-gray-600">Venez nous rendre visite</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            {{-- Adresse --}}
            @if($cafe->address)
                <div class="card p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">
                        <i class="fas fa-map-marker-alt mr-2"></i>Adresse
                    </h4>
                    <p class="text-gray-600 mb-2">{{ $cafe->address }}</p>
                    <p class="text-gray-600">
                        {{ $cafe->city }}{{ $cafe->city && $cafe->state ? ',' : '' }}
                        {{ $cafe->state }} {{ $cafe->zip_code }}
                    </p>
                </div>
            @endif

            {{-- Contact (Phone + Email) --}}
            <div class="card p-6">
                <h4 class="font-semibold text-gray-900 mb-4">
                    <i class="fas fa-phone mr-2"></i>Contact
                </h4>
                @if($cafe->phone)
                    <p class="text-gray-600 mb-2">
                        <a href="tel:{{ $cafe->phone }}" class="hover:underline">{{ $cafe->phone }}</a>
                    </p>
                @endif
                @if($cafe->email)
                    <p class="text-gray-600">
                        <a href="mailto:{{ $cafe->email }}" class="hover:underline">{{ $cafe->email }}</a>
                    </p>
                @endif
            </div>

            {{-- Website + Social Media --}}
            <div class="card p-6">
                <h4 class="font-semibold text-gray-900 mb-4">
                    <i class="fas fa-globe mr-2"></i>En ligne
                </h4>
                {{-- Website --}}
                @if($cafe->website)
                    <p class="text-gray-600 mb-4">
                        <a href="{{ $cafe->website }}" target="_blank" class="hover:underline">
                            {{ $cafe->website }}
                        </a>
                    </p>
                @endif

                {{-- Social Media --}}
                <div class="flex space-x-4">
                    @if($cafe->socialLinks->count() > 0)
                        <div class="text-center ">
                            <div class="flex justify-center flex-wrap gap-6">
                                @foreach($cafe->socialLinks as $socialLink)
                                    <a href="{{ $socialLink->url }}" target="_blank" 
                                    class="social-icon bg-white/20 rounded-full p-4 hover:bg-white/30 transition">
                                        <i class="fab fa-{{ strtolower($socialLink->platform) }} text-xl"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Footer -->
    <footer class="border-t border-gray-200 py-8">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <p class="text-gray-600">&copy; {{ date('Y') }} {{ $cafe->name }}. Tous droits réservés.</p>
            <p class="text-gray-500 text-sm mt-2">Propulsé par Cafe Portfolio Platform</p>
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