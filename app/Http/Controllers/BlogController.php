<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tag;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with(['user', 'category'])
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(10);
            
        return view('blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = BlogPost::with(['user', 'category', 'tags'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('blog.show', compact('post'));
    }
}
