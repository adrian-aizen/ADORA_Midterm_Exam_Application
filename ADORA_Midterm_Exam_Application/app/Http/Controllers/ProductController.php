<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function products() {
        $products =[
            'Death Note',
            'Jujutsu Kaisen',
            'Bleach',
            'Fullmetal Alchemist',
            'Gurren Lagann'    
        ];

        return view('book', ['products' => $products]);
    }
}
