<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use Cart;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_layanan'   => Layanan::count(),
            'total_pelanggan' => Pelanggan::count(),
            'layanan_trash'   => Layanan::onlyTrashed()->count(),
            'pelanggan_trash' => Pelanggan::onlyTrashed()->count(),
            'cart_items'      => Cart::getContent()->count(),
            'cart_total'      => Cart::getTotal(),
        ];

        $layanan_terbaru   = Layanan::latest()->take(5)->get();
        $pelanggan_terbaru = Pelanggan::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'layanan_terbaru', 'pelanggan_terbaru'));
    }
}
