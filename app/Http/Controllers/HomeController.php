<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     */
    public function index()
    {
        return view('home');
    }
}
