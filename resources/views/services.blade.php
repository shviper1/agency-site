@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-sm text-primary-500 font-bold tracking-widest uppercase mb-2">Our Services</h2>
                <p class="text-4xl font-extrabold text-white sm:text-5xl mb-6">
                    Comprehensive Digital Solutions
                </p>
                <p class="text-xl text-gray-400">
                    We leverage cutting-edge technologies to build scalable, secure, and high-performance applications.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $service)
                    <div class="group relative glass-panel rounded-3xl p-8 hover:bg-dark-800/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full opacity-10 blur-2xl group-hover:opacity-20 transition-opacity"></div>
                        
                        <div class="relative z-10">
                            <div class="inline-flex items-center justify-center p-4 bg-dark-800 border border-gray-700 rounded-2xl shadow-md mb-8 group-hover:scale-110 transition-transform duration-300">
                                @if($service->icon)
                                    <i class="{{ $service->icon }} text-primary-400 text-2xl"></i>
                                @else
                                    <i class="fa-solid fa-layer-group text-primary-400 text-2xl"></i>
                                @endif
                            </div>
                            
                            <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-primary-400 transition-colors">{{ $service->title }}</h3>
                            <p class="text-gray-400 leading-relaxed mb-6">
                                {{ $service->description }}
                            </p>
                            
                            <a href="{{ route('contact') }}" class="inline-flex items-center text-primary-400 font-semibold hover:text-primary-300">
                                Learn more <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="relative overflow-hidden py-24">
        <div class="absolute inset-0 bg-primary-900/20"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 lg:flex lg:items-center lg:justify-between text-center lg:text-left">
            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                <span class="block">Ready to get started?</span>
                <span class="block text-primary-400">Get in touch with us today.</span>
            </h2>
            <div class="mt-8 flex justify-center lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-full shadow">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-500 hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-primary-600/25">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
