@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-primary-900/30 border border-primary-700/50 text-primary-400 text-sm font-bold mb-6">
                    {{ $post->category->name ?? 'Article' }}
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center justify-center text-gray-400 space-x-4">
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full mr-3 border-2 border-gray-700 shadow-sm" src="https://ui-avatars.com/api/?name={{ $post->user->name }}&background=random" alt="">
                        <span class="font-medium text-white">{{ $post->user->name }}</span>
                    </div>
                    <span>&middot;</span>
                    <time datetime="{{ $post->published_at }}">
                        {{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}
                    </time>
                </div>
            </div>

            <!-- Featured Image -->
            @if($post->image)
                <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl border border-gray-800">
                    <img class="w-full object-cover" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                </div>
            @endif

            <!-- Content -->
            <div class="prose prose-lg prose-invert mx-auto">
                {!! nl2br(e($post->content)) !!}
            </div>

            <!-- Footer -->
            <div class="mt-16 pt-8 border-t border-gray-800 flex justify-between items-center">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center text-gray-400 hover:text-primary-400 font-medium transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Back to Blog
                </a>
                
                <div class="flex space-x-4">
                    <button class="text-gray-400 hover:text-primary-400 transition-colors">
                        <i class="fa-brands fa-twitter text-xl"></i>
                    </button>
                    <button class="text-gray-400 hover:text-primary-400 transition-colors">
                        <i class="fa-brands fa-facebook text-xl"></i>
                    </button>
                    <button class="text-gray-400 hover:text-primary-400 transition-colors">
                        <i class="fa-brands fa-linkedin text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
