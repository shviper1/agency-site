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

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($portfolios as $portfolio)
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="glass-panel rounded-2xl overflow-hidden group hover:bg-white/5 transition-all duration-300">
                        <div class="relative h-64 overflow-hidden">
                            @if($portfolio->image)
                                <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                            @else
                                <div class="w-full h-full bg-dark-800 flex items-center justify-center">
                                    <i class="fa-solid fa-briefcase text-6xl text-gray-700"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">{{ $portfolio->title }}</h3>
                            <p class="text-gray-400 mb-4">{{ $portfolio->client_name }}</p>
                            @if($portfolio->technologies)
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_slice(explode(',', $portfolio->technologies), 0, 3) as $tech)
                                        <span class="px-2 py-1 rounded-full bg-primary-600/20 text-primary-400 text-xs font-medium">
                                            {{ trim($tech) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $portfolios->links() }}
            </div>
        </div>
    </div>
@endsection
