<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksi')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pembayaran.show', compact('transaksi'));
    }
    public function unggahBukti(Request $request, $id)
{
    $transaksi = Transaksi::where('user_id', auth()->id())
        ->findOrFail($id);

    $request->validate([
        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $path = $request->file('bukti_pembayaran')
        ->store('bukti-pembayaran', 'public');

    $transaksi->update([
        'bukti_pembayaran' => $path,
        'status' => 'menunggu_verifikasi',
        'tanggal_pembayaran' => now(),
    ]);

    return redirect()
        ->route('pembayaran.show', $transaksi->id)
        ->with('success', 'Bukti pembayaran berhasil diunggah!');
}
}
