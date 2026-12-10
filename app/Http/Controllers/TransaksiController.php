<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
   public function index()
{
    $transaksi = Transaksi::all();

    return view('admin.transaksi.index', compact('transaksi'));
}
public function konfirmasi($id)
{
    $transaksi = Transaksi::findOrFail($id);

    if ($transaksi->status !== 'menunggu_verifikasi') {
        return back()->with('error', 'Transaksi belum siap dikonfirmasi.');
    }

    $transaksi->update([
        'status' => 'dibayar',
    ]);

    return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
}
}
