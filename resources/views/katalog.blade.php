@extends('layouts.app')

@section('content')
    <div class="container">
        @include('admin._alert')

        <section class="shop-hero">
            <div class="shop-crumb">Toko / Katalog</div>
            <h1 class="shop-title">Suku Cadang<br>&amp; Pendingin</h1>
            <p class="shop-sub">
                Komponen AC, kulkas, freezer, bahan instalasi, dan peralatan teknisi.
                Saring berdasarkan kategori, harga, dan ketersediaan stok.
            </p>
        </section>

        <div class="row g-4">
            {{-- Filter --}}
            <aside class="col-lg-3">
                <div class="panel">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="filter-title mb-0">Filter</div>
                        @if (request()->hasAny(['kategori', 'harga', 'stok', 'q', 'urut']))
                            <a href="{{ route('katalog') }}" class="small text-muted">Reset</a>
                        @endif
                    </div>

                    <div class="filter-label">Kategori</div>
                    @foreach ($kategoris as $kategori)
                        <a class="chip {{ request('kategori') == $kategori->id ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['kategori' => request('kategori') == $kategori->id ? null : $kategori->id, 'page' => null]) }}">
                            {{ $kategori->nama }} <small>{{ $kategori->produks_count }}</small>
                        </a>
                    @endforeach

                    <div class="filter-label">Harga</div>
                    @php $maks = max(1, collect($rentangHarga)->max('jumlah')); @endphp
                    @foreach ($rentangHarga as $r)
                        <a class="range-row {{ request('harga') === $r['key'] ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['harga' => request('harga') === $r['key'] ? null : $r['key'], 'page' => null]) }}">
                            <span class="lbl">{{ $r['label'] }}</span>
                            <span class="bar"><i style="width: {{ ($r['jumlah'] / $maks) * 100 }}%"></i></span>
                            <span class="n">{{ $r['jumlah'] }}</span>
                        </a>
                    @endforeach

                    <div class="filter-label">Ketersediaan</div>
                    <a class="d-flex justify-content-between align-items-center text-decoration-none text-dark"
                        href="{{ request()->fullUrlWithQuery(['stok' => request('stok') ? null : 1, 'page' => null]) }}">
                        <span class="small">Hanya yang tersedia</span>
                        <span class="switch {{ request('stok') ? 'on' : '' }}"></span>
                    </a>
                </div>
            </aside>

            {{-- Daftar produk --}}
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="text-muted"><strong class="text-dark">{{ $produks->total() }}</strong> produk</div>

                    <div class="d-flex flex-wrap gap-2">
                        <form method="GET" action="{{ route('katalog') }}" class="d-flex">
                            @foreach (request()->only(['kategori', 'harga', 'stok', 'urut']) as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-box"
                                placeholder="Cari produk...">
                        </form>

                        <select class="form-select sort-box" onchange="location = this.value">
                            @foreach (['nama' => 'Nama A-Z', 'termurah' => 'Harga termurah', 'termahal' => 'Harga termahal', 'terbaru' => 'Terbaru'] as $val => $teks)
                                <option value="{{ request()->fullUrlWithQuery(['urut' => $val, 'page' => null]) }}"
                                    @selected((request('urut') ?? 'nama') === $val)>Urutkan: {{ $teks }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3">
                    @forelse ($produks as $produk)
                        @php $habis = $produk->stok < 1; @endphp
                        <div class="col-6 col-md-4">
                            <div class="p-card {{ $habis ? 'out' : '' }}">
                                <div class="p-media">
                                    @if ($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
                                    @elseif ($produk->ketebalan)
                                        <span class="ph">&Oslash; {{ number_format($produk->ketebalan, 2) }}</span>
                                    @else
                                        <span class="ph">{{ mb_strtoupper(mb_substr($produk->nama, 0, 2)) }}</span>
                                    @endif
                                </div>

                                <div class="p-body">
                                    <h6 class="p-name">{{ $produk->nama }}</h6>
                                    <p class="p-meta">{{ $produk->kategori->nama }}, {{ $produk->satuan }}</p>

                                    <div class="p-foot">
                                        <div>
                                            <span class="p-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                            <span class="p-stock">{{ $habis ? 'Stok habis' : 'Stok ' . $produk->stok }}</span>
                                        </div>

                                        @if ($habis)
                                            <span class="add-btn off" aria-label="Stok habis"></span>
                                        @else
                                            @guest
                                                <a href="{{ route('login') }}" class="add-btn" aria-label="Login untuk memesan">+</a>
                                            @else
                                                @if (Auth::user()->role !== 'admin')
                                                    <form action="{{ route('keranjang.tambah', $produk) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="jumlah" value="1">
                                                        <button class="add-btn" aria-label="Tambah ke keranjang">+</button>
                                                    </form>
                                                @endif
                                            @endguest
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted">Produk tidak ditemukan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">{{ $produks->links() }}</div>
            </div>
        </div>
    </div>
@endsection