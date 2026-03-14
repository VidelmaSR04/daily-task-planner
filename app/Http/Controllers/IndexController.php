<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Menampilkan halaman landing page.
     */
    public function index()
    {
        return view('index');
    }
}
