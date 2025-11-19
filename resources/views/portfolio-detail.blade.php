@extends('layouts.app')

@section('content')
    <div class="min-h-screen py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Project Header -->
            <div class="mb-16">
                <a href="{{ route('portfolio') }}" class="inline-flex items-center text-gray-400 hover:text-primary-400 mb-6 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Back to Portfolio
                </a>
                
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">
                    {{ $portfolio->title }}
                </h1>
                
                <div class="flex flex-wrap gap-6 text-gray-400">
                    <div class="flex items-center">
                        <i class="fa-solid fa-user mr-2 text-primary-500"></i>
                        <span>{{ $portfolio->client_name }}</span>
                    </div>
                    @if($portfolio->technologies)
                        <div class="flex items-center">
                            <i class="fa-solid fa-code mr-2 text-primary-500"></i>
                            <span>{{ $portfolio->technologies }}</span>
                        </div>
                    @endif
                    @if($portfolio->link)
                        <a href="{{ $portfolio->link }}" target="_blank" class="flex items-center hover:text-primary-400 transition-colors">
                            <i class="fa-solid fa-link mr-2 text-primary-500"></i>
                            <span>Visit Project</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Featured Image -->
            @if($portfolio->image)
                <div class="mb-16 rounded-3xl overflow-hidden shadow-2xl border border-gray-800">
                    <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-full object-cover">
                </div>
            @endif

            <!-- Project Description -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-16">
                <div class="lg:col-span-2">
                    <div class="glass-panel rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-white mb-6">Project Overview</h2>
                        <div class="prose prose-lg prose-invert max-w-none">
                            <p class="text-gray-300 leading-relaxed">
                                {{ $portfolio->description }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Project Details Sidebar -->
                <div class="space-y-6">
                    <div class="glass-panel rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Project Details</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Client</p>
                                <p class="text-white font-medium">{{ $portfolio->client_name }}</p>
                            </div>
                            @if($portfolio->technologies)
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Technologies</p>
                                    <div class="flex flex-wrap gap-2 mt-2">
                                        @foreach(explode(',', $portfolio->technologies) as $tech)
                                            <span class="px-3 py-1 rounded-full bg-primary-600/20 text-primary-400 text-xs font-medium border border-primary-600/30">
                                                {{ trim($tech) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if($portfolio->link)
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Live Project</p>
                                    <a href="{{ $portfolio->link }}" target="_blank" class="text-primary-400 hover:text-primary-300 font-medium flex items-center">
                                        View Website <i class="fa-solid fa-external-link ml-2"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Share -->
                    <div class="glass-panel rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Share Project</h3>
                        <div class="flex gap-3">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('portfolio.show', $portfolio->slug)) }}&text={{ urlencode($portfolio->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('portfolio.show', $portfolio->slug)) }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('portfolio.show', $portfolio->slug)) }}&title={{ urlencode($portfolio->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-dark-800 flex items-center justify-center text-gray-400 hover:bg-primary-600 hover:text-white transition-all">
                                <i class="fa-brands fa-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Projects -->
            @if($relatedProjects->count() > 0)
                <div class="mt-20">
                    <h2 class="text-3xl font-bold text-white mb-10">More Projects</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach($relatedProjects as $related)
                            <a href="{{ route('portfolio.show', $related->slug) }}" class="glass-panel rounded-2xl overflow-hidden group hover:bg-white/5 transition-all duration-300">
                                @if($related->image)
                                    <div class="h-48 overflow-hidden">
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                @endif
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">
                                        {{ $related->title }}
                                    </h3>
                                    <p class="text-gray-400 text-sm">{{ $related->client_name }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
