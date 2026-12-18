<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'products'   => Product::with('category')->latest()->take(8)->get(),
            'categories' => Category::all(),
        ]);
    }
}
