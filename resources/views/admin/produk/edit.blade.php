
@extends('layouts.admin')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Edit Produk</h1>

<div class="card shadow mb-4">
    <div class="card-body">

        <form action="{{ route('admin.produk.update', $produk->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kode Produk</label>
                <input type="text" name="kode_produk"
                    class="form-control"
                    value="{{ old('kode_produk', $produk->kode_produk) }}">
            </div>

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk"
                    class="form-control"
                    value="{{ old('nama_produk', $produk->nama_produk) }}">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="Appetizer" {{ old('kategori', $produk->kategori) == 'Appetizer' ? 'selected' : '' }}>Appetizer</option>
                    <option value="Main Course" {{ old('kategori', $produk->kategori) == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                    <option value="Dessert" {{ old('kategori', $produk->kategori) == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                    class="form-control"
                    value="{{ old('harga', $produk->harga) }}">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar"
                    class="form-control-file"
                    accept=".jpg,.jpeg,.png">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    class="form-control"
                    value="{{ old('stok', $produk->stok) }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection
