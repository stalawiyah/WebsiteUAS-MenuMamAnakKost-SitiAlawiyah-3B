<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KeranjangController extends Controller
{
public function tambah(Request $request, $id)
{
    $produk = Produk::findOrFail($id);
if ($produk->stok < 1) {
    return back()->with('error', 'Stok produk sedang habis!');
}
    $keranjang = session()->get('keranjang', []);

    if (isset($keranjang[$id])) {
        if ($keranjang[$id]['jumlah'] >= $produk->stok) {
    return back()->with('error', 'Jumlah produk melebihi stok!');
}
        $keranjang[$id]['jumlah']++;
    } else {
        $keranjang[$id] = [
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'gambar' => $produk->gambar,
            'jumlah' => 1,
        ];
    }
    

    session()->put('keranjang', $keranjang);

    return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}
public function index()
{
    $keranjang = session()->get('keranjang', []);
    $total = 0;

foreach ($keranjang as $item) {
    $total += $item['harga'] * $item['jumlah'];
}

    return view('keranjang.index', compact('keranjang', 'total'));
}
public function hapus($id)
{
    $keranjang = session()->get('keranjang', []);

    unset($keranjang[$id]);

    session()->put('keranjang', $keranjang);

    return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
}
public function update(Request $request, $id)
{
    $request->validate([
        'jumlah' => 'required|integer|min:1',
    ]);

    $produk = Produk::findOrFail($id);
    $jumlah = $request->jumlah;

    if ($jumlah > $produk->stok) {
        return back()->with('error', 'Jumlah melebihi stok tersedia!');
    }

    $keranjang = session()->get('keranjang', []);

    if (isset($keranjang[$id])) {
        $keranjang[$id]['jumlah'] = $jumlah;
    }

    session()->put('keranjang', $keranjang);

    return back()->with('success', 'Jumlah produk berhasil diperbarui!');
}
}
