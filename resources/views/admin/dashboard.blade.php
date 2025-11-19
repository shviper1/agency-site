@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h3 class="text-3xl font-bold text-white tracking-tight">Dashboard</h3>
        <p class="text-gray-400 mt-2">Welcome back, {{ Auth::user()->name }}. Here's what's happening today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Blog Posts -->
        <div class="glass-panel rounded-2xl p-6 relative overflow-hidden group hover:bg-dark-800 transition-colors">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-primary-500/10 rounded-full blur-xl group-hover:bg-primary-500/20 transition-all"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-primary-500/20 flex items-center justify-center text-primary-500">
                    <i class="fa-solid fa-pen-nib text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-green-400 bg-green-400/10 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h4 class="text-3xl font-bold text-white mb-1">{{ \App\Models\BlogPost::count() }}</h4>
            <p class="text-gray-400 text-sm font-medium">Total Blog Posts</p>
        </div>

        <!-- Products -->
        <div class="glass-panel rounded-2xl p-6 relative overflow-hidden group hover:bg-dark-800 transition-colors">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center text-purple-500">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-green-400 bg-green-400/10 px-2 py-1 rounded-full">+5%</span>
            </div>
            <h4 class="text-3xl font-bold text-white mb-1">{{ \App\Models\Product::count() }}</h4>
            <p class="text-gray-400 text-sm font-medium">Active Products</p>
        </div>

        <!-- Projects -->
        <div class="glass-panel rounded-2xl p-6 relative overflow-hidden group hover:bg-dark-800 transition-colors">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-pink-500/10 rounded-full blur-xl group-hover:bg-pink-500/20 transition-all"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-pink-500/20 flex items-center justify-center text-pink-500">
                    <i class="fa-solid fa-briefcase text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-gray-500 bg-gray-500/10 px-2 py-1 rounded-full">0%</span>
            </div>
            <h4 class="text-3xl font-bold text-white mb-1">{{ \App\Models\Portfolio::count() }}</h4>
            <p class="text-gray-400 text-sm font-medium">Completed Projects</p>
        </div>

        <!-- Messages -->
        <div class="glass-panel rounded-2xl p-6 relative overflow-hidden group hover:bg-dark-800 transition-colors">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-orange-500/10 rounded-full blur-xl group-hover:bg-orange-500/20 transition-all"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-orange-500/20 flex items-center justify-center text-orange-500">
                    <i class="fa-solid fa-envelope text-xl"></i>
                </div>
                @php $unreadCount = \App\Models\Message::where('is_read', false)->count(); @endphp
                @if($unreadCount > 0)
                    <span class="text-xs font-semibold text-red-400 bg-red-400/10 px-2 py-1 rounded-full">New</span>
                @endif
            </div>
            <h4 class="text-3xl font-bold text-white mb-1">{{ $unreadCount }}</h4>
            <p class="text-gray-400 text-sm font-medium">Unread Messages</p>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Messages -->
        <div class="lg:col-span-2 glass-panel rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-xl font-bold text-white">Recent Messages</h4>
                <a href="{{ route('admin.messages.index') }}" class="text-sm text-primary-500 hover:text-primary-400 font-medium">View All</a>
            </div>
            
            <div class="space-y-4">
                @forelse(\App\Models\Message::latest()->take(5)->get() as $message)
                    <div class="flex items-center p-4 rounded-xl bg-dark-800/50 border border-gray-700/50 hover:bg-dark-800 transition-colors">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center text-white font-bold">
                                {{ substr($message->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="ml-4 flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $message->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $message->email }}</p>
                        </div>
                        <div class="ml-4 text-xs text-gray-500">
                            {{ $message->created_at->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        No messages yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="glass-panel rounded-2xl p-6">
            <h4 class="text-xl font-bold text-white mb-6">Quick Actions</h4>
            <div class="space-y-3">
                <a href="{{ route('admin.posts.create') }}" class="flex items-center p-3 rounded-xl bg-dark-800/50 border border-gray-700/50 hover:bg-primary-600 hover:border-primary-500 hover:text-white text-gray-300 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-dark-700 flex items-center justify-center mr-3 group-hover:bg-white/20">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <span class="font-medium">Write New Post</span>
                </a>
                <a href="{{ route('admin.products.create') }}" class="flex items-center p-3 rounded-xl bg-dark-800/50 border border-gray-700/50 hover:bg-purple-600 hover:border-purple-500 hover:text-white text-gray-300 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-dark-700 flex items-center justify-center mr-3 group-hover:bg-white/20">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <span class="font-medium">Add Product</span>
                </a>
                <a href="{{ route('admin.services.create') }}" class="flex items-center p-3 rounded-xl bg-dark-800/50 border border-gray-700/50 hover:bg-pink-600 hover:border-pink-500 hover:text-white text-gray-300 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-dark-700 flex items-center justify-center mr-3 group-hover:bg-white/20">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="font-medium">Add Service</span>
                </a>
                <a href="{{ route('admin.portfolios.create') }}" class="flex items-center p-3 rounded-xl bg-dark-800/50 border border-gray-700/50 hover:bg-orange-600 hover:border-orange-500 hover:text-white text-gray-300 transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-dark-700 flex items-center justify-center mr-3 group-hover:bg-white/20">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <span class="font-medium">Add Project</span>
                </a>
            </div>
        </div>
    </div>
@endsection
