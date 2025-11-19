<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ setting('site_name', config('app.name', 'Infinity')) }}</title>
    
    @if(setting('favicon'))
    <link rel="icon" type="image/x-icon" href="{{ asset_setting('favicon') }}">
    @endif
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ setting('meta_description', 'Premium web development and digital solutions') }}">
    <meta name="keywords" content="{{ setting('meta_keywords', 'web development, agency, software') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155',
                            600: '#475569',
                        },
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-panel {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a; 
        }
        ::-webkit-scrollbar-thumb {
            background: #334155; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569; 
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-100 bg-dark-900 selection:bg-primary-500 selection:text-white">
    <div class="min-h-screen flex flex-col relative overflow-x-hidden">
        <!-- Background Glow -->
        <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-600/10 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-[100px]"></div>
        </div>

        <!-- Header -->
        <header class="glass-nav fixed w-full top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            @if(setting('logo'))
                                <img src="{{ asset_setting('logo') }}" alt="{{ setting('agency_name', 'Infinity') }}" class="h-10 object-contain">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-primary-500/20 group-hover:shadow-primary-500/40 transition-all duration-300">
                                    {{ substr(setting('agency_name', 'I'), 0, 1) }}
                                </div>
                                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">
                                    {{ setting('agency_name', 'Infinity') }}
                                </span>
                            @endif
                        </a>
                    </div>

                    <!-- Desktop Nav -->
                    <div class="hidden md:flex items-center space-x-8">
                        <nav class="flex space-x-1">
                            @foreach(['Home' => 'home', 'Services' => 'services', 'Products' => 'products', 'Portfolio' => 'portfolio', 'Blog' => 'blog.index', 'Contact' => 'contact'] as $label => $route)
                                <a href="{{ route($route) }}" 
                                   class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->routeIs($route) || request()->routeIs(explode('.', $route)[0].'.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </nav>
                        
                        <div class="flex items-center gap-4 pl-6 border-l border-gray-800">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-bold hover:bg-primary-500 hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Log in</a>
                            @endauth
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-gray-400 hover:text-white focus:outline-none">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-dark-900/95 backdrop-blur border-t border-gray-800 absolute w-full">
                <div class="px-4 pt-4 pb-6 space-y-2">
                    @foreach(['Home' => 'home', 'Services' => 'services', 'Products' => 'products', 'Portfolio' => 'portfolio', 'Blog' => 'blog.index', 'Contact' => 'contact'] as $label => $route)
                        <a href="{{ route($route) }}" class="block px-4 py-3 rounded-xl text-base font-medium {{ request()->routeIs($route) ? 'bg-primary-600/20 text-primary-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block px-4 py-3 rounded-xl text-base font-medium text-white bg-primary-600 mt-4 text-center">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-base font-medium text-gray-400 hover:bg-gray-800 hover:text-white mt-4">Log in</a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow pt-20">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark-900 border-t border-gray-800 pt-16 pb-8 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-2">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 mb-6">
                            @if(setting('logo'))
                                <img src="{{ asset_setting('logo') }}" alt="{{ setting('agency_name', 'Infinity') }}" class="h-8 object-contain">
                            @else
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-md">
                                    {{ substr(setting('agency_name', 'I'), 0, 1) }}
                                </div>
                                <span class="text-xl font-bold text-white">{{ setting('agency_name', 'Infinity') }}</span>
                            @endif
                        </a>
                        <p class="text-gray-400 mb-6 max-w-md leading-relaxed">
                            {{ setting('site_description', 'Crafting exceptional digital experiences with cutting-edge technology.') }}
                        </p>
                        <div class="flex space-x-4">
                            @if(setting('facebook_url'))
                                <a href="{{ setting('facebook_url') }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all duration-300">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                            @endif
                            @if(setting('twitter_url'))
                                <a href="{{ setting('twitter_url') }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all duration-300">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            @endif
                            @if(setting('linkedin_url'))
                                <a href="{{ setting('linkedin_url') }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all duration-300">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                            @endif
                            @if(setting('instagram_url'))
                                <a href="{{ setting('instagram_url') }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all duration-300">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-6">Quick Links</h4>
                        <ul class="space-y-4">
                            <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Services</a></li>
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Products</a></li>
                            <li><a href="{{ route('portfolio') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Portfolio</a></li>
                            <li><a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Blog</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-6">Contact</h4>
                        <ul class="space-y-4">
                            @if(setting('contact_email'))
                                <li class="text-gray-400">{{ setting('contact_email') }}</li>
                            @endif
                            @if(setting('contact_phone'))
                                <li class="text-gray-400">{{ setting('contact_phone') }}</li>
                            @endif
                            @if(setting('contact_address'))
                                <li class="text-gray-400 text-sm">{{ setting('contact_address') }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center">
                    <p class="text-gray-500 text-sm">
                        {{ setting('footer_text', '© 2025 Infinity Developers. All rights reserved.') }}
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
