@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-3xl font-bold text-white tracking-tight">Create Product</h3>
        <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 hover:text-white transition-all font-medium border border-gray-700">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="glass-panel rounded-2xl p-8 max-w-4xl mx-auto">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 gap-6 mb-6">
                <!-- Name -->
                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="name">
                        Product Name
                    </label>
                    <input class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600 @error('name') border-red-500 @enderror" 
                           id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. SaaS Starter Kit">
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Overview -->
                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="overview">
                        Overview
                    </label>
                    <textarea class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600" 
                              id="overview" name="overview" rows="4" placeholder="Brief description of the product...">{{ old('overview') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Pricing -->
                    <div>
                        <label class="block text-gray-400 text-sm font-semibold mb-2" for="pricing">
                            Pricing
                        </label>
                        <input class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600" 
                               id="pricing" type="text" name="pricing" value="{{ old('pricing') }}" placeholder="e.g. $49 / month">
                    </div>
                    
                    <!-- Demo Link -->
                    <div>
                        <label class="block text-gray-400 text-sm font-semibold mb-2" for="demo_link">
                            Demo Link
                        </label>
                        <input class="w-full bg-dark-800 border border-gray-700 text-white rounded-xl py-3 px-4 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all placeholder-gray-600" 
                               id="demo_link" type="url" name="demo_link" value="{{ old('demo_link') }}" placeholder="https://demo.example.com">
                    </div>
                </div>

                <!-- Image -->
                <div>
                    <label class="block text-gray-400 text-sm font-semibold mb-2" for="image">
                        Product Image
                    </label>
                    <div class="flex items-center justify-center w-full">
                        <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-700 border-dashed rounded-xl cursor-pointer bg-dark-800 hover:bg-gray-800 transition-colors">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                </svg>
                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 2MB)</p>
                            </div>
                            <input id="image" name="image" type="file" class="hidden" />
                        </label>
                    </div>
                </div>

                <!-- Active Status -->
                <div class="flex items-center p-4 bg-dark-800/50 rounded-xl border border-gray-700/50">
                    <div class="flex items-center h-5">
                        <input id="is_active" type="checkbox" name="is_active" value="1" class="w-5 h-5 text-primary-600 bg-dark-900 border-gray-600 rounded focus:ring-primary-500 focus:ring-2 focus:ring-offset-gray-900" checked>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_active" class="font-medium text-gray-300">Active Status</label>
                        <p class="text-gray-500 text-xs">If unchecked, this product will be hidden from the public site.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-6 border-t border-gray-700">
                <button class="bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-500 hover:to-purple-500 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-primary-600/20 hover:shadow-primary-600/40 transform hover:scale-[1.02] transition-all duration-200" type="submit">
                    Create Product
                </button>
            </div>
        </form>
    </div>
@endsection
