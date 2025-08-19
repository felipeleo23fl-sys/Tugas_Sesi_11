<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContohController extends Controller
{
    public function index()
    {
        $title = 'contoh halaman blade';
        $products = ['Laptop','Mouse','Keyboard','Monitor'];
        //return view('contoh', ['products' => $products]);
        return view('contoh', compact('products','title'));
    }
}
