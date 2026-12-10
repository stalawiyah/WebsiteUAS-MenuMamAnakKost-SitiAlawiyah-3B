@extends('layouts.admin')

@section('content')

    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">
            Dashboard
        </h1>
        <div class="row">

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Produk
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $totalProduk }}
                </div>
            </div>
        </div>
    </div>

<div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Total Transaksi
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $totalTransaksi }}
            </div>
        </div>
    </div>
</div>
<div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                Total Stok
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $totalStok }}
            </div>
        </div>
    </div>
</div>
</div>
</div>

@endsection

