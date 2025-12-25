<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::paginate(12);
        return view('products.index', compact('products'));
    }

    public function show(Product $product): View
    {
        $related = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->take(4)
                          ->get();
        $reviews = $product->reviews;
        return view('products.show', compact('product', 'related', 'reviews'));
    }
}