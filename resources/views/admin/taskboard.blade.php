@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Admin Taskboard</h3>
        </div>

        <div class="row">
            <div class="col-md-4 mb-20">
                <div class="wg-box">
                    <h5 class="mb-10">Pesanan Perlu Diproses</h5>
                    <p class="body-text mb-20">Terdapat <strong>{{ $pendingOrders }}</strong> pesanan berstatus <em>Ordered</em> yang menunggu pengiriman.</p>
                    <a href="{{ route('admin.orders') }}" class="tf-button style-1">Lihat Orders</a>
                </div>
            </div>

            <div class="col-md-4 mb-20">
                <div class="wg-box">
                    <h5 class="mb-10">Stok Thrifting Terbatas</h5>
                    <p class="body-text mb-20">Terdapat <strong>{{ $lowStockProducts }}</strong> produk sepatu dengan stok &le; 1 unit.</p>
                    <a href="{{ route('admin.products') }}" class="tf-button style-1">Cek Products</a>
                </div>
            </div>

            <div class="col-md-4 mb-20">
                <div class="wg-box">
                    <h5 class="mb-10">Pesan Pelanggan (Inbox)</h5>
                    <p class="body-text mb-20">Total <strong>{{ $unreadContacts }}</strong> pesan masuk dari halaman Contact Us.</p>
                    <a href="{{ route('admin.contacts') }}" class="tf-button style-1">Buka Inbox</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
