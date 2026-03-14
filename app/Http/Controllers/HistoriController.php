<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoriController extends Controller
{
     /**
     * Tampilkan halaman histori aktivitas.
     */
    public function index()
    {
        return view('histori');
}
}
