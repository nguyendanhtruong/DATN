<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $featured = Product::where('is_featured', 1)->take(8)->get();
        $new = Product::where('is_new', 1)->take(8)->get();
        return view('home', compact('featured', 'new'));
    }
}