<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Infinity Admin') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
                            500: '#6366f1',
                            600: '#4f46e5',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-sidebar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a; 
        }
        ::-webkit-scrollbar-thumb {
            background: #334155; 
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569; 
        }
    </style>
</head>
<body class="font-sans antialiased bg-dark-900 text-gray-100">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">
        
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-72 glass-sidebar transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            
            <!-- Logo -->
            <div class="flex items-center justify-center h-20 border-b border-gray-800/50">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-primary-500/20 group-hover:shadow-primary-500/40 transition-all">
                        I
                    </div>
                    <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">
                        Infinity
                    </span>
                </a>
            </div>

            <!-- Nav - Scrollable -->
            <nav class="mt-8 px-4 space-y-2 overflow-y-auto flex-1 pb-32" style="max-height: calc(100vh - 200px);">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Menu</p>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <span class="font-medium">Dashboard</span>
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-8 mb-4">Content</p>

                <a href="{{ route('admin.posts.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.posts.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.posts.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-pen-nib"></i>
                    </div>
                    <span class="font-medium">Blog Posts</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.categories.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.categories.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-folder-tree"></i>
                    </div>
                    <span class="font-medium">Categories</span>
                </a>

                <a href="{{ route('admin.tags.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.tags.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.tags.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <span class="font-medium">Tags</span>
                </a>

                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.products.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.products.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <span class="font-medium">Products</span>
                </a>

                <a href="{{ route('admin.services.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.services.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.services.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="font-medium">Services</span>
                </a>

                <a href="{{ route('admin.portfolios.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.portfolios.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.portfolios.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <span class="font-medium">Portfolio</span>
                </a>

                <a href="{{ route('admin.testimonials.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-quote-right"></i>
                    </div>
                    <span class="font-medium">Testimonials</span>
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-8 mb-4">Communication</p>

                <a href="{{ route('admin.messages.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.messages.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.messages.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <span class="font-medium">Messages</span>
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-8 mb-4">System</p>

                <a href="{{ route('admin.settings.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.settings.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.settings.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-gear"></i>
                    </div>
                    <span class="font-medium">Settings</span>
                </a>

                <a href="{{ route('admin.branding.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.branding.*') ? 'bg-primary-600/10 text-primary-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.branding.*') ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' : 'bg-gray-800 text-gray-500 group-hover:bg-gray-700 group-hover:text-white' }} transition-all">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <span class="font-medium">Branding</span>
                </a>
            </nav>
            
            <!-- User Profile Bottom -->
            <div class="absolute bottom-0 w-full p-4 border-t border-gray-800/50 bg-dark-900/50 backdrop-blur">
                <div class="flex items-center gap-3">
                    <img class="h-10 w-10 rounded-full border-2 border-gray-700" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-dark-900 relative">
            <!-- Background Glow -->
            <div class="absolute top-0 left-0 w-full h-96 bg-primary-600/10 blur-[100px] pointer-events-none"></div>

            <!-- Topbar Mobile -->
            <header class="lg:hidden flex items-center justify-between h-16 px-4 border-b border-gray-800 bg-dark-900/80 backdrop-blur z-40 sticky top-0">
                <div class="flex items-center">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-400 hover:text-white focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <span class="ml-4 text-lg font-bold text-white">Infinity Admin</span>
                </div>
                <div class="flex items-center">
                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="">
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto relative z-10">
                <div class="container mx-auto px-6 py-8">
                    @if (session('success'))
                        <div class="glass-panel border-l-4 border-green-500 text-green-400 px-6 py-4 rounded-xl mb-6 flex items-center shadow-lg shadow-green-500/10" role="alert">
                            <i class="fa-solid fa-circle-check mr-3 text-xl"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="glass-panel border-l-4 border-red-500 text-red-400 px-6 py-4 rounded-xl mb-6 flex items-center shadow-lg shadow-red-500/10" role="alert">
                            <i class="fa-solid fa-circle-exclamation mr-3 text-xl"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
