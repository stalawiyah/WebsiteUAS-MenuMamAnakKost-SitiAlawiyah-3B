<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalProduk = Produk::count();

    $totalTransaksi = Transaksi::count();

    $totalStok = Produk::sum('stok');

    return view('dashboard', compact(
        'totalProduk',
        'totalTransaksi',
        'totalStok'
    ));
}
}
