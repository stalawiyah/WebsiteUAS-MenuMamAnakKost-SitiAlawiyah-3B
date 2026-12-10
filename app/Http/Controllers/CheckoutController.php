<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function proses()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        try {
            $transaksi = DB::transaction(function () use ($keranjang) {
                $total = 0;
                $daftarProduk = [];

                foreach ($keranjang as $id => $item) {
                    $produk = Produk::where('id', $id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($item['jumlah'] > $produk->stok) {
                        throw new \Exception(
                            'Stok ' . $produk->nama_produk . ' tidak mencukupi!'
                        );
                    }

                    $subtotal = $produk->harga * $item['jumlah'];
                    $total += $subtotal;

                    $daftarProduk[] = [
                        'produk' => $produk,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $subtotal,
                    ];
                }

                $transaksi = Transaksi::create([
                    'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
                    'user_id' => auth()->id(),
                    'total_harga' => $total,
                    'status' => 'pending',
                    'metode_pembayaran' => 'transfer',
                ]);

                foreach ($daftarProduk as $item) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id' => $item['produk']->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['produk']->harga,
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['produk']->decrement('stok', $item['jumlah']);
                }

                return $transaksi;
            });

            session()->forget('keranjang');

            return redirect()->route('pembayaran.show', $transaksi->id);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
