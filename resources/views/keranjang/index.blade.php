@extends('layouts.pengunjung')

@section('content')
<div class="container">
    <h2>Keranjang Belanja</h2>

    @if (count($keranjang) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($keranjang as $id => $item)
                    <tr>
                        <td>{{ $item['nama_produk'] }}</td>
                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('keranjang.update', $id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="number"
                                    name="jumlah"
                                    value="{{ $item['jumlah'] }}"
                                    min="1"
                                    style="width: 70px;">

                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                        <td>
                        <form action="{{ route('keranjang.hapus', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
                <h4 class="mt-3">
            Total Belanja: Rp {{ number_format($total, 0, ',', '.') }}
        </h4>
            <form action="{{ route('checkout.proses') }}" method="POST">
        @csrf

        <button type="submit" class="btn btn-success">
            Checkout
        </button>
    </form>
    @else
        <p>Keranjang masih kosong.</p>
    @endif
</div>
@endsection