<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('nama')->get();

        $produks = Produk::with('kategori')
            ->when($request->q, fn($query, $q) => $query->where('nama', 'like', "%{$q}%"))
            ->when($request->kategori, fn($query, $k) => $query->where('kategori_id', $k))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('katalog', compact('kategoris', 'produks'));
    }
}
