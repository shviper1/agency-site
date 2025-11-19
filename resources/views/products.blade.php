@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h1 class="text-4xl font-extrabold text-white sm:text-5xl mb-6">Our Products</h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    Accelerate your business with our premium, ready-to-deploy software solutions.
                </p>
            </div>

            <div class="grid gap-10 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($products as $product)
                    <div class="flex flex-col glass-panel rounded-2xl overflow-hidden hover:bg-dark-800/50 transition-all duration-300 group">
                        <a href="{{ route('products.show', $product->slug) }}" class="relative h-56 bg-dark-800 overflow-hidden">
                            @if($product->image)
                                <img class="w-full h-full object-contain p-6 transform group-hover:scale-105 transition-transform duration-500" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-600">
                                    <i class="fa-solid fa-box-open text-4xl"></i>
                                </div>
                            @endif
                            @if($product->pricing)
                                <div class="absolute top-4 right-4 bg-gradient-to-r from-primary-600 to-purple-600 backdrop-blur px-4 py-2 rounded-full text-sm font-bold text-white shadow-lg">
                                    {{ $product->pricing }}
                                </div>
                            @endif
                        </a>
                        
                        <div class="flex-1 p-8 flex flex-col">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors">{{ $product->name }}</h3>
                            </a>
                            <div class="flex-1 text-gray-400 text-sm leading-relaxed mb-6">
                                <p>{{ Str::limit($product->overview, 150) }}</p>
                            </div>
                            
                            <div class="mt-auto pt-6 border-t border-gray-700 flex items-center justify-between">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-primary-400 font-semibold hover:text-primary-300 transition-colors flex items-center">
                                    View Details <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                                @if($product->demo_link)
                                    <a href="{{ $product->demo_link }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-500 shadow-lg hover:shadow-primary-500/25 transition-all">
                                        <i class="fa-solid fa-eye mr-2"></i> Demo
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
