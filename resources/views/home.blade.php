@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative pt-20 pb-32 lg:pt-32 lg:pb-40 overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-dark-800 border border-gray-700 text-primary-400 text-sm font-medium mb-8 animate-fade-in-up">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                </span>
                Transforming Ideas into Reality
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-8 leading-tight">
                Building the <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-purple-500">Future</span> of <br class="hidden md:block" /> Digital Experiences
            </h1>
            
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-400 mb-10 leading-relaxed">
                We are a premium digital agency specializing in high-end software development, SaaS platforms, and futuristic web solutions.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="px-8 py-4 rounded-xl bg-primary-600 text-white font-bold text-lg hover:bg-primary-500 hover:shadow-lg hover:shadow-primary-500/25 hover:-translate-y-1 transition-all duration-300">
                    Start Your Project
                </a>
                <a href="{{ route('portfolio') }}" class="px-8 py-4 rounded-xl bg-dark-800 text-white border border-gray-700 font-bold text-lg hover:bg-dark-700 hover:-translate-y-1 transition-all duration-300">
                    View Our Work
                </a>
            </div>
            
            <!-- Hero Image/Mockup -->
            <div class="mt-20 relative max-w-5xl mx-auto group">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary-500 to-purple-600 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                <div class="relative rounded-2xl overflow-hidden border border-gray-800 bg-dark-900 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-1.2.1&auto=format&fit=crop&w=2426&q=80" alt="App Screenshot" class="w-full opacity-90 hover:opacity-100 transition-opacity duration-500">
                    
                    <!-- Overlay Gradient -->
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm text-primary-500 font-bold tracking-widest uppercase mb-3">Our Expertise</h2>
                <p class="text-4xl font-extrabold text-white mb-6">
                    Crafted for Excellence
                </p>
                <p class="text-xl text-gray-400">
                    We deliver world-class solutions tailored to your specific business needs.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="group relative p-8 glass-panel rounded-3xl hover:bg-dark-800/50 transition-all duration-300 hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-purple-500/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-dark-800 border border-gray-700 flex items-center justify-center text-primary-400 mb-6 group-hover:scale-110 group-hover:border-primary-500/30 transition-all duration-300">
                            @if($service->icon)
                                <i class="{{ $service->icon }} text-2xl"></i>
                            @else
                                <i class="fa-solid fa-layer-group text-2xl"></i>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors">{{ $service->title }}</h3>
                        <p class="text-gray-400 leading-relaxed">
                            {{ $service->description }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
    <div class="py-24 bg-dark-800/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
                <div>
                    <h2 class="text-4xl font-extrabold text-white mb-4">Featured Products</h2>
                    <p class="text-xl text-gray-400">Ready-to-deploy solutions for your business.</p>
                </div>
                <a href="{{ route('products') }}" class="flex items-center text-primary-400 hover:text-primary-300 font-semibold transition-colors">
                    View All Products <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="group glass-panel rounded-2xl overflow-hidden hover:border-primary-500/30 transition-all duration-300">
                        <div class="relative h-64 overflow-hidden">
                            @if($product->image)
                                <img class="w-full h-full object-contain p-6 transform group-hover:scale-110 transition-transform duration-700" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="w-full h-full bg-dark-800 flex items-center justify-center">
                                    <i class="fa-solid fa-box text-4xl text-gray-700"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/20 to-transparent opacity-60 group-hover:opacity-40 transition-opacity"></div>
                            @if($product->pricing)
                                <div class="absolute top-4 right-4">
                                    <span class="px-4 py-2 rounded-full bg-gradient-to-r from-primary-600 to-purple-600 backdrop-blur text-xs font-bold text-white shadow-lg">
                                        {{ $product->pricing }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">{{ $product->name }}</h3>
                            <p class="text-gray-400 text-sm mb-6 line-clamp-2">{{ $product->overview }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-primary-400 hover:text-primary-300 flex items-center">
                                    View Details <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Blog Posts -->
    @if($latestPosts->count() > 0)
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-white mb-4">Latest Insights</h2>
                <p class="text-xl text-gray-400">Thoughts and trends from our tech experts.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($latestPosts as $post)
                    <article class="flex flex-col glass-panel rounded-2xl overflow-hidden hover:bg-dark-800/50 transition-all duration-300 group">
                        <div class="h-48 overflow-hidden relative">
                            @if($post->image)
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                            @else
                                <div class="w-full h-full bg-dark-800 flex items-center justify-center">
                                    <i class="fa-solid fa-newspaper text-4xl text-gray-700"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full bg-primary-600/90 backdrop-blur text-xs font-bold text-white uppercase tracking-wider shadow-lg">
                                    {{ $post->category->name ?? 'Article' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1 p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <time datetime="{{ $post->published_at }}">
                                        {{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}
                                    </time>
                                    <span class="mx-2">&middot;</span>
                                    <span>{{ $post->user->name }}</span>
                                </div>
                                <a href="{{ route('blog.show', $post->slug) }}" class="block mt-2">
                                    <h3 class="text-xl font-bold text-white group-hover:text-primary-400 transition-colors">
                                        {{ $post->title }}
                                    </h3>
                                    <p class="mt-3 text-base text-gray-400 line-clamp-3">
                                        {{ Str::limit(strip_tags($post->content), 120) }}
                                    </p>
                                </a>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('blog.show', $post->slug) }}" class="text-primary-400 hover:text-primary-300 font-semibold text-sm flex items-center">
                                    Read Article <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-primary-900/20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl mb-6">
                Ready to launch your next big idea?
            </h2>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                Join hundreds of successful companies that trust Infinity Developers with their digital transformation.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-500 hover:to-purple-500 shadow-lg shadow-primary-600/25 hover:shadow-primary-600/40 hover:-translate-y-1 transition-all duration-300">
                Start Your Project
            </a>
        </div>
    </div>
@endsection
