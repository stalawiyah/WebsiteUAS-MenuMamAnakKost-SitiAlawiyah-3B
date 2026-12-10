<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KatalogController extends Controller
{
    public function index()
{
    $produks = Produk::where('stok', '>', 0)->get();

    return view('katalog.index', compact('produks'));
}
}
