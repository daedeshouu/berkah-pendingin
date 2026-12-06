<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $produks = Produk::whereIn('id', array_keys($keranjang))->get();

        $items = $produks->map(fn($p) => [
            'produk' => $p,
            'jumlah' => $keranjang[$p->id],
            'subtotal' => $p->harga * $keranjang[$p->id],
        ]);

        $total = $items->sum('subtotal');

        return view('keranjang.index', compact('items', 'total'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        $keranjang = session('keranjang', []);
        $jumlah = ($keranjang[$produk->id] ?? 0) + (int) $request->jumlah;

        if ($jumlah > $produk->stok) {
            return back()->with('error', "Stok {$produk->nama} hanya tersisa {$produk->stok}.");
        }

        $keranjang[$produk->id] = $jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', "Stok {$produk->nama} hanya tersisa {$produk->stok}.");
        }

        $keranjang = session('keranjang', []);
        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id] = (int) $request->jumlah;
            session(['keranjang' => $keranjang]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}