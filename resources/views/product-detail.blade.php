@extends('layouts.app')

@section('content')
    <div class="min-h-screen py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Product Header -->
            <div class="mb-16">
                <a href="{{ route('products') }}" class="inline-flex items-center text-gray-400 hover:text-primary-400 mb-6 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Back to Products
                </a>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                    <!-- Product Image -->
                    <div class="glass-panel rounded-3xl overflow-hidden p-8">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-contain rounded-2xl">
                        @else
                            <div class="w-full h-96 bg-dark-800 rounded-2xl flex items-center justify-center">
                                <i class="fa-solid fa-box text-8xl text-gray-700"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div>
                        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">
                            {{ $product->name }}
                        </h1>
                        
                        @if($product->pricing)
                            <div class="mb-8">
                                <span class="inline-block px-6 py-3 rounded-xl bg-gradient-to-r from-primary-600 to-purple-600 text-white text-2xl font-bold shadow-lg shadow-primary-600/30">
                                    {{ $product->pricing }}
                                </span>
                            </div>
                        @endif

                        <div class="prose prose-lg prose-invert mb-8">
                            <p class="text-gray-300 text-lg leading-relaxed">
                                {{ $product->overview }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-4 mb-8">
                            @if($product->demo_link)
                                <a href="{{ $product->demo_link }}" target="_blank" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-primary-600 to-purple-600 text-white rounded-xl font-bold shadow-lg shadow-primary-600/30 hover:shadow-primary-600/50 transform hover:scale-105 transition-all duration-300">
                                    <i class="fa-solid fa-eye mr-2"></i> Live Demo
                                </a>
                            @endif
                            <button class="inline-flex items-center px-8 py-4 glass-panel rounded-xl text-white font-bold hover:bg-white/10 transition-all duration-300">
                                <i class="fa-solid fa-shopping-cart mr-2"></i> Purchase Now
                            </button>
                        </div>

                        <!-- Product Features -->
                        @if($product->features && $product->features->count() > 0)
                            <div class="glass-panel rounded-2xl p-6 mb-8">
                                <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                                    <i class="fa-solid fa-check-circle text-primary-500 mr-2"></i>
                                    Key Features
                                </h3>
                                <ul class="space-y-3">
                                    @foreach($product->features as $feature)
                                        <li class="flex items-start text-gray-300">
                                            <i class="fa-solid fa-check text-primary-400 mr-3 mt-1"></i>
                                            <span>{{ $feature->feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Share Product -->
                        <div class="glass-panel rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-white mb-4">Share this Product</h3>
                            <div class="flex gap-3">
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('products.show', $product->slug)) }}&text={{ urlencode($product->name) }}" target="_blank" class="w-12 h-12 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('products.show', $product->slug)) }}" target="_blank" class="w-12 h-12 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('products.show', $product->slug)) }}&title={{ urlencode($product->name) }}" target="_blank" class="w-12 h-12 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Description Section -->
            <div class="mb-16">
                <div class="glass-panel rounded-2xl p-8">
                    <h2 class="text-3xl font-bold text-white mb-6">Product Overview</h2>
                    <div class="prose prose-lg prose-invert max-w-none">
                        <p class="text-gray-300 leading-relaxed text-lg">
                            {{ $product->overview }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->count() > 0)
                <div class="mt-20">
                    <h2 class="text-3xl font-bold text-white mb-10">You May Also Like</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach($relatedProducts as $related)
                            <a href="{{ route('products.show', $related->slug) }}" class="glass-panel rounded-2xl overflow-hidden group hover:bg-white/5 transition-all duration-300">
                                @if($related->image)
                                    <div class="h-48 overflow-hidden bg-dark-800 flex items-center justify-center p-6">
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                @else
                                    <div class="h-48 bg-dark-800 flex items-center justify-center">
                                        <i class="fa-solid fa-box text-6xl text-gray-700"></i>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">
                                        {{ $related->name }}
                                    </h3>
                                    <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ Str::limit($related->overview, 80) }}</p>
                                    @if($related->pricing)
                                        <p class="text-primary-400 font-bold text-lg">{{ $related->pricing }}</p>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
