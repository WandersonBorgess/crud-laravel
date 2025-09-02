<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // List
    public function index()
    {
        $products = Product::latest()->paginate(5);
        return View('products.index', compact('products'));
    }

    // Form ADD

    public function create()
    {
        return view('posts.create');
    }

    
}
