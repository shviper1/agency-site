@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h1 class="text-4xl font-extrabold text-white sm:text-5xl mb-6">Our Blog</h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    Insights, tutorials, and news from the world of technology.
                </p>
            </div>

            <div class="grid gap-12 lg:grid-cols-3">
                @foreach($posts as $post)
                    <article class="flex flex-col glass-panel rounded-2xl overflow-hidden hover:bg-dark-800/50 transition-all duration-300 group">
                        <div class="h-56 overflow-hidden relative">
                            @if($post->image)
                                <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                            @else
                                <div class="w-full h-full bg-dark-800 flex items-center justify-center text-gray-600">
                                    <i class="fa-solid fa-newspaper text-4xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full bg-primary-600/90 backdrop-blur text-xs font-bold text-white uppercase tracking-wider shadow-lg">
                                    {{ $post->category->name ?? 'Article' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex-1 p-8 flex flex-col">
                            <div class="flex items-center text-sm text-gray-400 mb-4">
                                <time datetime="{{ $post->published_at }}">
                                    {{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}
                                </time>
                                <span class="mx-2">&middot;</span>
                                <div class="flex items-center">
                                    <img class="h-6 w-6 rounded-full mr-2 border border-gray-700" src="https://ui-avatars.com/api/?name={{ $post->user->name }}&background=random" alt="">
                                    <span>{{ $post->user->name }}</span>
                                </div>
                            </div>
                            
                            <a href="{{ route('blog.show', $post->slug) }}" class="block group">
                                <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors">
                                    {{ $post->title }}
                                </h3>
                                <p class="text-gray-400 leading-relaxed line-clamp-3 mb-6">
                                    {{ Str::limit(strip_tags($post->content), 150) }}
                                </p>
                            </a>
                            
                            <div class="mt-auto pt-6 border-t border-gray-700">
                                <a href="{{ route('blog.show', $post->slug) }}" class="text-primary-400 font-semibold hover:text-primary-300 flex items-center">
                                    Read Article <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection
