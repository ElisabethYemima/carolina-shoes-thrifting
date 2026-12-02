@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Help & Support Center</h3>
        </div>

        <div class="wg-box">
            <h5 class="mb-15">Panduan Pengelolaan KAROLINA SHOES</h5>
            <ul class="list-unstyled body-text">
                <li class="mb-10"><strong>1. Manajemen Produk Thrifting:</strong> Pastikan setiap sepatu unik yang diunggah memiliki status stok <code>1</code> dan foto utama yang jelas di menu <em>Products</em>.</li>
                <li class="mb-10"><strong>2. Konfirmasi Pesanan:</strong> Ubah status pesanan dari <em>Ordered</em> menjadi <em>Delivered</em> setelah resi pengiriman terkonfirmasi di menu <em>Order</em>.</li>
                <li class="mb-10"><strong>3. Kode Promo:</strong> Atur masa berlaku dan minimal belanja kupon diskon melalui menu <em>Coupons</em>.</li>
            </ul>
            <div class="divider my-20"></div>
            <p class="body-text">Butuh bantuan teknis sistem? Hubungi tim IT melalui email: <strong>support@karolinashoes.com</strong></p>
        </div>
    </div>
</div>
@endsection
