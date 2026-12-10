<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{

protected $fillable = [
    'kode_transaksi',
    'user_id',
    'total_harga',
    'status',
    'metode_pembayaran',
    'bukti_pembayaran',
    'tanggal_pembayaran',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function detailTransaksi()
{
    return $this->hasMany(DetailTransaksi::class);
}
}
