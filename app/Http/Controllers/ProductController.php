<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index()
{
    $products = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'description' => 'Powerful laptop for work and study.',
            'price' => 1200,
            'is_available' => true,
        ],
        [
            'id' => 2,
            'name' => 'Phone',
            'description' => 'Latest smartphone with great camera.',
            'price' => 800,
            'is_available' => false,
        ],
        [
            'id' => 3,
            'name' => 'Headphones',
            'description' => 'Wireless noise-cancelling headphones.',
            'price' => 150,
            'is_available' => true,
        ],
    ];

    return view('home', compact('products'));
}
}
