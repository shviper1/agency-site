<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = BlogPost::where('status', 'published')->latest()->take(3)->get();
        $featuredProducts = Product::where('is_active', true)->latest()->take(3)->get();
        $recentProjects = Portfolio::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        $services = Service::where('is_active', true)->take(4)->get();

        return view('home', compact('latestPosts', 'featuredProducts', 'recentProjects', 'testimonials', 'services'));
    }
}
