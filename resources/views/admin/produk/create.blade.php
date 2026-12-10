
@extends('layouts.admin')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Tambah Produk</h1>

<div class="card shadow mb-4">
    <div class="card-body">

        <form action="{{ route('admin.produk.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Kode Produk</label>
                <input type="text" name="kode_produk"
                    class="form-control"
                    value="{{ old('kode_produk') }}">
                @error('kode_produk')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk"
                    class="form-control"
                    value="{{ old('nama_produk') }}">
                @error('nama_produk')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Appetizer">Appetizer</option>
                    <option value="Main Course">Main Course</option>
                    <option value="Dessert">Dessert</option>
                </select>
                @error('kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                    class="form-control"
                    value="{{ old('harga') }}">
                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar"
                    class="form-control-file"
                    accept=".jpg,.jpeg,.png">
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    class="form-control"
                    value="{{ old('stok') }}">
                @error('stok')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Produk
            </button>

            <a href="{{ route('admin.produk.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
