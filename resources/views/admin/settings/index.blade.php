@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Site Settings</h1>
            <p class="text-gray-400 text-sm mt-1">Manage your website configuration</p>
        </div>
        <button type="submit" form="settings-form" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-primary-600/20 flex items-center gap-2">
            <i class="fa-solid fa-save"></i> Save Changes
        </button>
    </div>

    <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- General Settings -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-primary-500"></i> General Information
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Site Name</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? config('app.name') }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Site Description</label>
                        <textarea name="site_description" rows="3" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Footer Copyright Text</label>
                        <input type="text" name="footer_text" value="{{ $settings['footer_text'] ?? 'All rights reserved.' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-address-card text-primary-500"></i> Contact Details
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Contact Email</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Address</label>
                        <textarea name="contact_address" rows="3" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['contact_address'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-share-nodes text-primary-500"></i> Social Media
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Facebook URL</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-brands fa-facebook text-gray-500"></i>
                            </div>
                            <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Twitter URL</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-brands fa-twitter text-gray-500"></i>
                            </div>
                            <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">LinkedIn URL</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-brands fa-linkedin text-gray-500"></i>
                            </div>
                            <input type="url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Instagram URL</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-brands fa-instagram text-gray-500"></i>
                            </div>
                            <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass text-primary-500"></i> SEO Configuration
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Meta Title (Default)</label>
                        <input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Meta Description (Default)</label>
                        <textarea name="meta_description" rows="3" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['meta_description'] ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="agency, software, development">
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
