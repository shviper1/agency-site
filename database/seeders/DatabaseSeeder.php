<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@infinity.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest technology trends and insights'],
            ['name' => 'Web Development', 'slug' => 'web-development', 'description' => 'Web development tutorials and tips'],
            ['name' => 'Mobile Apps', 'slug' => 'mobile-apps', 'description' => 'Mobile application development'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'UI/UX design principles'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Tags
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Vue.js', 'slug' => 'vuejs'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'CSS', 'slug' => 'css'],
            ['name' => 'Tailwind', 'slug' => 'tailwind'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }

        // Create Services
        $services = [
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Custom web applications built with modern technologies like Laravel, React, and Vue.js. We create scalable, secure, and high-performance solutions.',
                'icon' => 'fa-solid fa-code',
                'is_active' => true,
            ],
            [
                'title' => 'Mobile App Development',
                'slug' => 'mobile-app-development',
                'description' => 'Native and cross-platform mobile applications for iOS and Android. Beautiful, fast, and user-friendly mobile experiences.',
                'icon' => 'fa-solid fa-mobile-screen',
                'is_active' => true,
            ],
            [
                'title' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'description' => 'User-centered design that combines aesthetics with functionality. We create intuitive interfaces that users love.',
                'icon' => 'fa-solid fa-paintbrush',
                'is_active' => true,
            ],
            [
                'title' => 'Cloud Solutions',
                'slug' => 'cloud-solutions',
                'description' => 'Scalable cloud infrastructure and deployment solutions. AWS, Google Cloud, and Azure expertise.',
                'icon' => 'fa-solid fa-cloud',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create Products
        $products = [
            [
                'name' => 'Agency CMS Pro',
                'slug' => 'agency-cms-pro',
                'overview' => 'Complete content management system designed specifically for digital agencies. Manage clients, projects, and content effortlessly.',
                'pricing' => '$299/year',
                'demo_link' => 'https://demo.agencycms.com',
                'is_active' => true,
            ],
            [
                'name' => 'Portfolio Builder',
                'slug' => 'portfolio-builder',
                'overview' => 'Showcase your work beautifully with our drag-and-drop portfolio builder. Perfect for designers and developers.',
                'pricing' => '$99/year',
                'demo_link' => 'https://demo.portfoliobuilder.com',
                'is_active' => true,
            ],
            [
                'name' => 'Client Dashboard',
                'slug' => 'client-dashboard',
                'overview' => 'Give your clients real-time access to project progress, invoices, and communication in one beautiful dashboard.',
                'pricing' => '$199/year',
                'demo_link' => 'https://demo.clientdashboard.com',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Portfolio Items
        $portfolios = [
            [
                'title' => 'E-Commerce Platform',
                'slug' => 'ecommerce-platform',
                'description' => 'A modern e-commerce platform with advanced features including AI-powered recommendations and real-time inventory management.',
                'client_name' => 'TechMart Inc.',
                'technologies' => 'Laravel, Vue.js, Stripe, AWS',
                'link' => 'https://techmart.example.com',
            ],
            [
                'title' => 'Healthcare Management System',
                'slug' => 'healthcare-management',
                'description' => 'Comprehensive healthcare management solution for hospitals and clinics with patient records, appointments, and billing.',
                'client_name' => 'MediCare Solutions',
                'technologies' => 'Laravel, React, MySQL, Docker',
                'link' => 'https://medicare.example.com',
            ],
            [
                'title' => 'Real Estate Portal',
                'slug' => 'real-estate-portal',
                'description' => 'Property listing and management platform with virtual tours, mortgage calculators, and agent dashboards.',
                'client_name' => 'PropertyHub',
                'technologies' => 'Laravel, Next.js, PostgreSQL',
                'link' => 'https://propertyhub.example.com',
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }

        // Create Testimonials
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'company' => 'TechStart Inc.',
                'feedback' => 'Infinity Developers transformed our vision into reality. Their expertise in Laravel and modern web technologies is unmatched. Highly recommended!',
                'rating' => 5,
            ],
            [
                'name' => 'Michael Chen',
                'company' => 'Digital Ventures',
                'feedback' => 'Working with Infinity was a game-changer for our business. They delivered a scalable solution that exceeded our expectations.',
                'rating' => 5,
            ],
            [
                'name' => 'Emily Rodriguez',
                'company' => 'Creative Studios',
                'feedback' => 'Professional, responsive, and incredibly talented. They built us a stunning website that our clients love.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }

        // Create Site Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Infinity Developers', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Premium web development and digital solutions agency', 'type' => 'text'],
            ['key' => 'footer_text', 'value' => '© 2025 Infinity Developers. All rights reserved.', 'type' => 'text'],
            ['key' => 'contact_email', 'value' => 'hello@infinity.com', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => '+1 (555) 123-4567', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => '123 Innovation Drive, Tech City, TC 90210', 'type' => 'text'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/infinity', 'type' => 'text'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com/infinity', 'type' => 'text'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com/company/infinity', 'type' => 'text'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/infinity', 'type' => 'text'],
            ['key' => 'meta_title', 'value' => 'Infinity Developers - Premium Web Development Agency', 'type' => 'text'],
            ['key' => 'meta_description', 'value' => 'Leading web development agency specializing in Laravel, React, and modern web technologies', 'type' => 'text'],
            ['key' => 'meta_keywords', 'value' => 'web development, laravel, react, agency, software development', 'type' => 'text'],
            ['key' => 'agency_name', 'value' => 'Infinity Developers', 'type' => 'text'],
            ['key' => 'tagline', 'value' => 'Building Digital Excellence', 'type' => 'text'],
            ['key' => 'primary_color', 'value' => '#4f46e5', 'type' => 'color'],
            ['key' => 'secondary_color', 'value' => '#9333ea', 'type' => 'color'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }

        // Create Sample Blog Posts
        $user = User::first();
        $category = Category::first();
        
        $posts = [
            [
                'title' => 'Getting Started with Laravel 11',
                'slug' => 'getting-started-with-laravel-11',
                'content' => 'Laravel 11 brings exciting new features and improvements to the framework. In this comprehensive guide, we\'ll explore the latest additions and how to leverage them in your projects...',
                'excerpt' => 'Discover the new features and improvements in Laravel 11',
                'status' => 'published',
                'published_at' => now(),
                'user_id' => $user->id,
                'category_id' => $category->id,
            ],
            [
                'title' => 'Modern Web Design Trends 2025',
                'slug' => 'modern-web-design-trends-2025',
                'content' => 'The web design landscape is constantly evolving. Here are the top trends shaping the industry in 2025, from glassmorphism to AI-powered design tools...',
                'excerpt' => 'Explore the cutting-edge design trends defining 2025',
                'status' => 'published',
                'published_at' => now(),
                'user_id' => $user->id,
                'category_id' => Category::where('slug', 'design')->first()->id,
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}
