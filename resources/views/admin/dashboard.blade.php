@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- HEADER -->
<div class="mb-4">
    <div class="p-4 rounded-4 text-white"
         style="background: linear-gradient(135deg, #14532d, #166534);">
        <h3 class="mb-1">Dashboard Admin</h3>
        <p class="mb-0 opacity-75">Kasir Stok System 🌿</p>
    </div>
</div>

<!-- STATS -->
<div class="row g-4">

    <!-- KATEGORI -->
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Kategori</p>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Kategori::count() }}</h2>
                </div>
                <div class="icon-box">📁</div>
            </div>
        </div>
    </div>

    <!-- PRODUK -->
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Produk</p>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Produk::count() }}</h2>
                </div>
                <div class="icon-box">📦</div>
            </div>
        </div>
    </div>

    <!-- STOK -->
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Stok</p>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Produk::sum('stok') }}</h2>
                </div>
                <div class="icon-box">📊</div>
            </div>
        </div>
    </div>

</div>

<!-- INFO SECTION -->
<div class="mt-4">
    <div class="card p-4">
        <h5 class="mb-2">Ringkasan Sistem</h5>
        <p class="text-muted mb-0">
            Sistem ini digunakan untuk mengelola produk dan kategori dengan role admin dan user.
        </p>
    </div>
</div>

<!-- ICON STYLE -->
<style>
.icon-box {
    width: 45px;
    height: 45px;
    border-radius: 14px;
    background: #eaf7ee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}
</style>

@endsection