@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Branding & Identity</h1>
            <p class="text-gray-400 text-sm mt-1">Customize your agency's visual identity</p>
        </div>
        <button type="submit" form="branding-form" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-primary-600/20 flex items-center gap-2">
            <i class="fa-solid fa-save"></i> Save Changes
        </button>
    </div>

    <form id="branding-form" action="{{ route('admin.branding.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Logo & Favicon -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-image text-primary-500"></i> Logo & Favicon
                </h3>
                
                <div class="space-y-6">
                    <!-- Logo Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Agency Logo</label>
                        @if(isset($settings['logo']))
                            <div class="mb-4 p-4 bg-dark-800 rounded-xl border border-gray-700">
                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Current Logo" class="h-16 object-contain">
                            </div>
                        @endif
                        <div class="relative">
                            <input type="file" name="logo" id="logo" accept="image/*" class="hidden" onchange="previewImage(this, 'logo-preview')">
                            <label for="logo" class="flex items-center justify-center w-full px-4 py-3 bg-dark-800 border-2 border-dashed border-gray-700 rounded-xl cursor-pointer hover:border-primary-500 transition-colors">
                                <div class="text-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-500 mb-2"></i>
                                    <p class="text-sm text-gray-400">Click to upload logo</p>
                                    <p class="text-xs text-gray-600 mt-1">PNG, JPG, SVG (Max 2MB)</p>
                                </div>
                            </label>
                        </div>
                        <div id="logo-preview" class="mt-4 hidden">
                            <img src="" alt="Preview" class="h-16 object-contain">
                        </div>
                    </div>

                    <!-- Favicon Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Favicon</label>
                        @if(isset($settings['favicon']))
                            <div class="mb-4 p-4 bg-dark-800 rounded-xl border border-gray-700">
                                <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Current Favicon" class="h-8 object-contain">
                            </div>
                        @endif
                        <div class="relative">
                            <input type="file" name="favicon" id="favicon" accept="image/*" class="hidden" onchange="previewImage(this, 'favicon-preview')">
                            <label for="favicon" class="flex items-center justify-center w-full px-4 py-3 bg-dark-800 border-2 border-dashed border-gray-700 rounded-xl cursor-pointer hover:border-primary-500 transition-colors">
                                <div class="text-center">
                                    <i class="fa-solid fa-icons text-2xl text-gray-500 mb-2"></i>
                                    <p class="text-sm text-gray-400">Click to upload favicon</p>
                                    <p class="text-xs text-gray-600 mt-1">ICO, PNG (32x32 or 64x64)</p>
                                </div>
                            </label>
                        </div>
                        <div id="favicon-preview" class="mt-4 hidden">
                            <img src="" alt="Preview" class="h-8 object-contain">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agency Information -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-building text-primary-500"></i> Agency Information
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Agency Name</label>
                        <input type="text" name="agency_name" value="{{ $settings['agency_name'] ?? 'Infinity Developers' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Tagline / Slogan</label>
                        <input type="text" name="tagline" value="{{ $settings['tagline'] ?? 'Building Digital Excellence' }}" class="w-full bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="e.g., Building Digital Excellence">
                    </div>
                </div>
            </div>

            <!-- Color Scheme -->
            <div class="glass-panel p-6 rounded-2xl lg:col-span-2">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-palette text-primary-500"></i> Color Scheme
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Primary Color</label>
                        <div class="flex gap-3">
                            <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#4f46e5' }}" class="h-12 w-20 bg-dark-800 border border-gray-700 rounded-xl cursor-pointer">
                            <input type="text" value="{{ $settings['primary_color'] ?? '#4f46e5' }}" class="flex-1 bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors" readonly>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Used for buttons, links, and accents</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Secondary Color</label>
                        <div class="flex gap-3">
                            <input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#9333ea' }}" class="h-12 w-20 bg-dark-800 border border-gray-700 rounded-xl cursor-pointer">
                            <input type="text" value="{{ $settings['secondary_color'] ?? '#9333ea' }}" class="flex-1 bg-dark-800 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-primary-500 focus:ring-primary-500 transition-colors" readonly>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Used for gradients and highlights</p>
                    </div>
                </div>

                <!-- Color Preview -->
                <div class="mt-8 p-6 bg-dark-800 rounded-xl border border-gray-700">
                    <p class="text-sm font-medium text-gray-400 mb-4">Preview</p>
                    <div class="flex gap-4">
                        <button type="button" class="px-6 py-3 rounded-xl font-bold text-white shadow-lg transition-all" style="background: {{ $settings['primary_color'] ?? '#4f46e5' }}">
                            Primary Button
                        </button>
                        <button type="button" class="px-6 py-3 rounded-xl font-bold text-white shadow-lg transition-all" style="background: linear-gradient(to right, {{ $settings['primary_color'] ?? '#4f46e5' }}, {{ $settings['secondary_color'] ?? '#9333ea' }})">
                            Gradient Button
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const img = preview.querySelector('img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Update color text inputs when color picker changes
        document.querySelectorAll('input[type="color"]').forEach(colorInput => {
            colorInput.addEventListener('input', function() {
                this.nextElementSibling.value = this.value;
            });
        });
    </script>
@endsection
