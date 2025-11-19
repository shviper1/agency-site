<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => BlogPost::count(),
            'products' => Product::count(),
            'projects' => Portfolio::count(),
            'messages' => Message::where('is_read', false)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
