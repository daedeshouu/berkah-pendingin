<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalKategori' => Kategori::count(),
            'totalPesanan' => Pesanan::count(),
            'pesananBaru' => Pesanan::where('status', 'diproses')->count(),
        ]);
    }
}
