<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index()
    {
        return view('dashboard');
    }

    // Nanti method untuk catatan, pengingat, histori, pengaturan
    // akan ditambahkan sesuai halaman yang dikirim.
}
