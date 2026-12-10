@extends('layouts.pengunjung')

@section('content')

<div class="container py-4">

    <div class="card shadow mb-4"
         style="border-radius: 15px; border-left: 5px solid #A85F3B;">

        <div class="card-body">

            <h3 style="color: #A85F3B; font-weight: bold;">
                <i class="fas fa-money-bill-wave"></i>
                Instruksi Pembayaran
            </h3>

            <p class="text-muted">
                Silakan lakukan simulasi pembayaran sesuai informasi berikut.
            </p>

            <hr>

            <h5>Kode Transaksi</h5>
            <p class="font-weight-bold">
                {{ $transaksi->kode_transaksi }}
            </p>

            <h5>Total Pembayaran</h5>
            <h2 style="color: #A85F3B; font-weight: bold;">
                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
            </h2>

            <hr>

            <h5>Informasi Rekening Tujuan</h5>

            <div class="p-3"
                 style="background: #FFF9F2; border-radius: 10px;">

                <p><strong>Bank:</strong> BCA (Simulasi)</p>
                <p><strong>Nomor Rekening:</strong> 1234567890</p>
                <p><strong>Atas Nama:</strong> Menu Mam Anak Kost</p>

                <small class="text-muted">
                    Informasi rekening ini hanya digunakan untuk demonstrasi UAS.
                    Tidak digunakan untuk transaksi keuangan sungguhan.
                </small>

            </div>

            <hr>

            <h5>Rincian Pesanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead style="background: #FFF0E3;">
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transaksi->detailTransaksi as $detail)
                            <tr>
                                <td>{{ $detail->produk->nama_produk ?? 'Produk' }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <span class="font-weight-bold">Status Pembayaran:</span>

                @if ($transaksi->status == 'menunggu_verifikasi')
    <span class="badge badge-info">
        Menunggu Verifikasi Admin
    </span>
@elseif ($transaksi->status == 'dibayar')
    <span class="badge badge-success">
        Pembayaran Dikonfirmasi
    </span>
@else
    <span class="badge badge-warning">
        Menunggu Pembayaran
    </span>
@endif
            </div>

            <hr>

            <h5>Unggah Bukti Pembayaran</h5>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('pembayaran.unggahBukti', $transaksi->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="form-group">
        <label for="bukti_pembayaran">
            Pilih gambar bukti pembayaran
        </label>

        <input type="file"
               name="bukti_pembayaran"
               id="bukti_pembayaran"
               class="form-control"
               accept="image/jpeg,image/png"
               required>
    </div>

    <button type="submit"
            class="btn"
            style="background: #A85F3B; color: white;">
        Unggah Bukti Pembayaran
    </button>
</form>
        </div>
    </div>
</div>

@endsection
