
@extends('layouts.admin')
@section('content')

    <h1 class="h3 mb-4 text-gray-800">Data Produk</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Produk Menu Mam Anak Kost
            </h6>
        </div>

        <div class="card-body">

    <div class="mb-3">
        <a href="{{ route('admin.produk.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
                                <form action="{{ route('admin.produk.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama atau kode produk..."
                            value="{{ $search ?? '' }}">

                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </form>
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th style="width: 100px;">Gambar</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produks as $produk)
                            <tr>
                               <td>{{ $produks->firstItem() + $loop->index }}</td>
                                <td>{{ $produk->kode_produk }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                               <td style="width: 100px; text-align: center;">
                                    @if ($produk->gambar)
                                        <img src="{{ asset('storage/' . (str_starts_with($produk->gambar, 'produk/') ? $produk->gambar : 'produk/produk-lama/img/' . $produk->gambar)) }}"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;"
                                            alt="">
                                    @else
                                        Tidak ada gambar
                                    @endif
                                </td>
                                <td>{{ $produk->kategori }}</td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $produk->stok }}</td>


                            <td>
                                <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                                    method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                            <div class="mt-3">
                {{ $produks->links() }}
            </div>
            </div>
        </div>
    </div>
@endsection