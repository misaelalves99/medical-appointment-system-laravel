<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Página inicial
     */
    public function index()
    {
        return view('home.home'); // aponta para resources/views/home/home.blade.php
    }
}
