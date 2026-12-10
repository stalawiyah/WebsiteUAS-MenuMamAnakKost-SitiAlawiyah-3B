@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Riwayat Transaksi</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="min-w-full border border-gray-300">
            <thead>
                <tr>
                    <th class="border px-4 py-2 text-left">No</th>
                    <th class="border px-4 py-2 text-left">Kode Transaksi</th>
                    <th class="border px-4 py-2 text-left">Nama Pembeli</th>
                    <th class="border px-4 py-2 text-left">Tanggal</th>
                    <th class="border px-4 py-2 text-left">Total Harga</th>
                    <th class="border px-4 py-2 text-left">Status</th>
                    <th class="border px-4 py-2 text-left">Bukti Pembayaran</th>
                    <th class="border px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($transaksi as $item)
                <tr>
                    <td class="border px-4 py-2">
                        {{ $loop->iteration }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $item->kode_transaksi }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $item->user->name ?? 'Pengguna dihapus' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $item->created_at->format('d-m-Y') }}
                    </td>

                    <td class="border px-4 py-2">
                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $item->status }}
                    </td>

                    <td class="border px-4 py-2">
                        @if ($item->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                               target="_blank">
                                <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                     alt="Bukti Pembayaran"
                                     width="100">
                            </a>
                        @else
                            Belum ada bukti
                        @endif
                    </td>

                    <td class="border px-4 py-2">
                        @if ($item->status == 'menunggu_verifikasi' && $item->bukti_pembayaran)
                            <form action="{{ route('admin.transaksi.konfirmasi', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Konfirmasi pembayaran ini?')">
                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-sm">
                                    Konfirmasi
                                </button>
                            </form>
                        @elseif ($item->status == 'dibayar')
                            <span class="text-success">
                                Sudah dikonfirmasi
                            </span>
                        @else
                            <span class="text-muted">
                                Menunggu pembayaran
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
