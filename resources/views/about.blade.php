@extends('layouts.app')

@section('content')
    <!-- About Hero -->
    <div class="relative py-24 lg:py-32 overflow-hidden">
        <div class="absolute inset-0">
            <img class="w-full h-full object-cover opacity-20" src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=2850&q=80" alt="Team working">
            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/90 to-transparent"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold text-white sm:text-5xl md:text-6xl mb-6">
                We Are <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-purple-500">Infinity</span>
            </h1>
            <p class="mt-4 text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                A collective of visionaries, creators, and engineers dedicated to redefining the digital landscape. We don't just build software; we craft experiences.
            </p>
        </div>
    </div>

    <!-- Our Story -->
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 lg:items-center">
                <div class="mb-12 lg:mb-0">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-gray-800">
                        <img class="object-cover w-full h-full" src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-1.2.1&auto=format&fit=crop&w=1567&q=80" alt="Meeting">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary-600/20 to-purple-600/20 mix-blend-overlay"></div>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl mb-6">
                        Our Journey
                    </h2>
                    <div class="prose prose-lg text-gray-400">
                        <p class="mb-4">
                            Founded in 2020, Infinity Developers emerged from a shared belief: technology should be intuitive, beautiful, and powerful. We started as a small team of three in a garage, fueled by coffee and code.
                        </p>
                        <p>
                            Today, we are a global team serving clients from startups to Fortune 500s. Our mission remains unchanged: to solve complex problems with elegant solutions. We believe in transparency, collaboration, and pushing the boundaries of what's possible on the web.
                        </p>
                    </div>
                    
                    <div class="mt-10 grid grid-cols-2 gap-8">
                        <div class="glass-panel p-6 rounded-2xl text-center">
                            <p class="text-4xl font-bold text-primary-400">100+</p>
                            <p class="mt-1 text-gray-400">Projects Delivered</p>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl text-center">
                            <p class="text-4xl font-bold text-purple-400">98%</p>
                            <p class="mt-1 text-gray-400">Client Retention</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials -->
    @if($testimonials->count() > 0)
    <div class="py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    Trusted by Innovators
                </h2>
                <p class="mt-4 text-xl text-gray-400">
                    Hear from the people who build the future with us.
                </p>
            </div>
            
            <div class="grid gap-8 lg:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <div class="glass-panel p-8 rounded-2xl hover:bg-dark-800/50 transition-all duration-300">
                        <div class="flex items-center mb-6">
                            @if($testimonial->image)
                                <img class="h-14 w-14 rounded-full object-cover mr-4 border-2 border-primary-500" src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}">
                            @else
                                <div class="h-14 w-14 rounded-full bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl mr-4 shadow-md">
                                    {{ substr($testimonial->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h4 class="text-lg font-bold text-white">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-primary-400 font-medium">{{ $testimonial->company }}</p>
                            </div>
                        </div>
                        <div class="flex mb-4 text-yellow-400">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fa-solid fa-star {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-gray-700' }} text-sm mr-1"></i>
                            @endfor
                        </div>
                        <p class="text-gray-300 italic leading-relaxed">"{{ $testimonial->feedback }}"</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection
