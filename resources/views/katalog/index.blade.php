@extends('layouts.pengunjung')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">Katalog Menu Mam Anak Kost</h2>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            @forelse ($produks as $produk)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">

            @if ($produk->gambar)
            @php
                $lokasiGambar = str_contains($produk->gambar, 'produk/')
                    ? 'storage/' . $produk->gambar
                    : 'storage/produk/produk-lama/img/' . $produk->gambar;
            @endphp

                    <img src="{{ asset($lokasiGambar) }}"
                        class="card-img-top"
                        style="height: 200px; object-fit: cover;">
            @endif

                        <div class="card-body">
                            <h5>{{ $produk->nama_produk }}</h5>

                            <p>
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>

                            <p>Stok: {{ $produk->stok }}</p>

                            <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada produk tersedia.</p>
            @endforelse
        </div>
    </div>
@endsection