<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function books() {
        $mangas = [
            'Death Note',
            'Jujutsu Kaisen',
            'Bleach',
            'Fullmetal Alchemist',
            'Gurren Lagann'    
        ];

        return view('book', ['mangas' => $mangas]);
    }
}
