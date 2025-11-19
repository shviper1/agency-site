@extends('layouts.app')

@section('content')
    <div class="min-h-screen py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Contact Info -->
                <div>
                    <h2 class="text-sm text-primary-500 font-bold tracking-widest uppercase mb-2">Get in Touch</h2>
                    <h1 class="text-4xl font-extrabold text-white sm:text-5xl mb-8">
                        Let's Talk About Your Project
                    </h1>
                    <p class="text-xl text-gray-400 mb-12 leading-relaxed">
                        Have a project in mind? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-dark-800 border border-gray-700 text-primary-400">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-white">Email</h3>
                                <p class="mt-1 text-gray-400">hello@infinity.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-dark-800 border border-gray-700 text-primary-400">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-white">Phone</h3>
                                <p class="mt-1 text-gray-400">+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-dark-800 border border-gray-700 text-primary-400">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-white">Office</h3>
                                <p class="mt-1 text-gray-400">123 Innovation Drive, Tech City, TC 90210</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="glass-panel rounded-3xl p-8 lg:p-12">
                    @if(session('success'))
                        <div class="mb-8 bg-green-900/30 border border-green-800 text-green-400 px-6 py-4 rounded-xl flex items-center" role="alert">
                            <i class="fa-solid fa-circle-check mr-3"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                            <input type="text" name="name" id="name" autocomplete="name" class="block w-full rounded-xl border-gray-700 bg-dark-800 text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 transition-colors" required placeholder="John Doe">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input id="email" name="email" type="email" autocomplete="email" class="block w-full rounded-xl border-gray-700 bg-dark-800 text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 transition-colors" required placeholder="john@example.com">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" class="block w-full rounded-xl border-gray-700 bg-dark-800 text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 transition-colors" required placeholder="How can we help you?"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transform hover:scale-[1.02] transition-all duration-300">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
