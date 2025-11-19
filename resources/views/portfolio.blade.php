@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h1 class="text-4xl font-extrabold text-white sm:text-5xl mb-6">Our Portfolio</h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    A showcase of our finest work. We take pride in delivering exceptional results for our clients.
                </p>
            </div>

            <div class="grid gap-10 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($portfolios as $portfolio)
                    <div class="group relative glass-panel rounded-2xl overflow-hidden hover:bg-dark-800/50 transition-all duration-300 hover:-translate-y-2">
                        <div class="aspect-w-16 aspect-h-10 bg-dark-800 overflow-hidden relative">
                            @if($portfolio->image)
                                <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->client_name }}" class="w-full h-full object-center object-cover transform group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-dark-800 text-gray-600">
                                    <i class="fa-solid fa-image text-4xl"></i>
                                </div>
                            @endif
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                                <p class="text-primary-400 font-medium text-sm mb-1">{{ $portfolio->technologies }}</p>
                                <h3 class="text-xl font-bold text-white">
                                    @if($portfolio->link)
                                        <a href="{{ $portfolio->link }}" target="_blank" class="hover:underline">
                                            <span aria-hidden="true" class="absolute inset-0"></span>
                                            {{ $portfolio->client_name }}
                                        </a>
                                    @else
                                        {{ $portfolio->client_name }}
                                    @endif
                                </h3>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">{{ $portfolio->client_name }}</h3>
                            <p class="text-gray-400 text-sm line-clamp-3 leading-relaxed">{{ $portfolio->description }}</p>
                            
                            @if($portfolio->link)
                            <div class="mt-4 pt-4 border-t border-gray-700 flex justify-end">
                                <span class="text-primary-400 text-sm font-semibold flex items-center group-hover:translate-x-1 transition-transform">
                                    View Project <i class="fa-solid fa-arrow-right ml-2"></i>
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $portfolios->links() }}
            </div>
        </div>
    </div>
@endsection
