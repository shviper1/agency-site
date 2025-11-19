@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-3xl font-bold text-white tracking-tight">Create Service</h3>
        <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 hover:text-white transition-all font-medium border border-gray-700">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="glass-panel rounded-2xl p-8 max-w-4xl mx-auto">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 gap-6 mb-6">
                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="title">
                        Service Title
                    </label>
                    <input class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600 @error('title') border-red-500 @enderror" 
                           id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Web Development">
                    @error('title')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="description">
                        Description
                    </label>
                    <textarea class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600 @error('description') border-red-500 @enderror" 
                              id="description" name="description" rows="5" required placeholder="Describe the service...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="icon">
                        Icon Class (FontAwesome)
                    </label>
                    <div class="flex gap-4">
                        <input class="flex-1 bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600" 
                               id="icon" type="text" name="icon" value="{{ old('icon') }}" placeholder="e.g. fa-solid fa-code">
                        <div class="w-12 h-12 rounded-xl bg-dark-800 border border-gray-700 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-icons"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Use FontAwesome classes like <code>fa-solid fa-code</code>.</p>
                </div>

                <div class="flex items-center p-4 bg-dark-800/50 rounded-xl border border-gray-700/50">
                    <div class="flex items-center h-5">
                        <input id="is_active" type="checkbox" name="is_active" value="1" class="w-5 h-5 text-primary-600 bg-dark-900 border-gray-600 rounded focus:ring-primary-500 focus:ring-2 focus:ring-offset-gray-900" checked>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_active" class="font-medium text-gray-300">Active Status</label>
                        <p class="text-gray-500 text-xs">If unchecked, this service will be hidden from the public site.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-6 border-t border-gray-700">
                <button class="bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-500 hover:to-purple-500 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-primary-600/20 hover:shadow-primary-600/40 transform hover:scale-[1.02] transition-all duration-200" type="submit">
                    Create Service
                </button>
            </div>
        </form>
    </div>
@endsection
