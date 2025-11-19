<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->paginate(12);
        return view('portfolio', compact('portfolios'));
    }

    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->firstOrFail();
        $relatedProjects = Portfolio::where('id', '!=', $portfolio->id)->latest()->take(3)->get();
        return view('portfolio-detail', compact('portfolio', 'relatedProjects'));
    }
}
