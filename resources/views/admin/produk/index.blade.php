@extends('layouts.admin')

@section('title', 'Data Produk')

@section('content')

{{-- TOAST NOTIFICATION --}}
@if(session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div class="toast show" role="alert" data-bs-autohide="true" data-bs-delay="3000">
        <div class="toast-header bg-success text-white">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong class="me-auto">Berhasil!</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            {{ session('success') }}
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div class="toast show" role="alert" data-bs-autohide="true" data-bs-delay="3000">
        <div class="toast-header bg-danger text-white">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong class="me-auto">Gagal!</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            {{ session('error') }}
        </div>
    </div>
</div>
@endif

<style>
    /* Tooltip */
    .tooltip-icon {
        position: relative;
        display: inline-block;
    }
    .tooltip-icon .tooltip-text {
        visibility: hidden;
        background-color: #333;
        color: #fff;
        text-align: center;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        position: absolute;
        z-index: 1;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .tooltip-icon .tooltip-text::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #333 transparent transparent transparent;
    }
    .tooltip-icon:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }

    /* Animasi tombol */
    .btn-icon-animate {
        transition: all 0.2s ease-in-out;
    }
    .btn-icon-animate:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .btn-icon-animate:active {
        transform: translateY(0);
    }

    /* Card produk */
    .produk-card {
        transition: 0.2s;
    }
    .produk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    /* Pagination */
    .pagination {
        margin-bottom: 0;
        gap: 4px;
        flex-wrap: wrap;
    }
    .pagination .page-item .page-link {
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 6px;
        color: #4b5563;
        background-color: white;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .pagination .page-item .page-link:hover {
        background-color: #f3f4f6;
        color: #1f2937;
    }
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-color: #3b82f6;
        color: white;
    }
    .pagination .page-item.disabled .page-link {
        color: #9ca3af;
        background-color: #f9fafb;
        cursor: not-allowed;
    }
    .pagination svg {
        width: 12px !important;
        height: 12px !important;
    }

    /* Tombol aksi */
    .btn-action {
        transition: all 0.2s ease;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-action i {
        font-size: 14px;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        gap: 8px;
    }
    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: white;
    }
    .btn-edit:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        color: white;
    }
    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: white;
    }
    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: white;
    }

    /* Badge stok */
    .badge-stok {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .badge-tipis {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }
    .badge-aman {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    /* Harga & nama produk */
    .harga-produk {
        color: #1e293b;
        font-weight: 800;
    }
    .nama-produk {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    /* Toast */
    .toast {
        min-width: 250px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border-radius: 12px;
        overflow: hidden;
    }
    .toast-header {
        border-bottom: none;
        padding: 10px 15px;
    }
    .toast-body {
        padding: 12px 15px;
        background: white;
    }
</style>

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">📦 Data Produk</h3>
        <small class="text-muted">Kelola semua produk toko Anda</small>
    </div>

    <div class="d-flex gap-2">
        {{-- IMPORT EXCEL --}}
        <div class="tooltip-icon">
            <form action="{{ route('pro.import.excel') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="btn btn-primary rounded-4 btn-icon-animate mb-0" style="cursor: pointer;">
                    <i class="bi bi-upload"></i>
                    <input type="file" name="file" hidden onchange="this.form.submit()">
                </label>
            </form>
            <span class="tooltip-text">📂 Import data dari file Excel</span>
        </div>

        {{-- EXPORT EXCEL --}}
        <div class="tooltip-icon">
            <a href="{{ route('pro.export.excel') }}" class="btn btn-success rounded-4 btn-icon-animate">
                <i class="bi bi-file-earmark-excel"></i>
            </a>
            <span class="tooltip-text">📊 Export data ke Excel (XLSX)</span>
        </div>

        {{-- EXPORT PDF --}}
        <div class="tooltip-icon">
            <a href="{{ route('pro.export.pdf') }}" class="btn btn-danger rounded-4 btn-icon-animate">
                <i class="bi bi-file-earmark-pdf"></i>
            </a>
            <span class="tooltip-text">📄 Export data ke PDF</span>
        </div>

        {{-- TAMBAH PRODUK --}}
        <a href="{{ route('pro.create') }}" class="btn btn-dark rounded-4 px-4 btn-icon-animate">
            + Tambah Produk
        </a>
    </div>
</div>

{{-- STATISTIK CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <small class="text-muted">📊 Total Produk</small>
                <h3 class="fw-bold">{{ $totalProduk }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <small class="text-muted">📂 Kategori</small>
                <h3 class="fw-bold">{{ $totalKategori }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <small class="text-muted">⚠️ Stok Tipis</small>
                <h3 class="fw-bold text-danger">{{ $stokTipis }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <small class="text-muted">📦 Total Stok</small>
                <h3 class="fw-bold">{{ $totalStok }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- SEARCH BAR --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" name="search" class="form-control rounded-4 ps-5" placeholder="🔍 Cari produk..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
</div>

{{-- PRODUK GRID --}}
<div class="row g-4">
    @forelse($produks as $p)
    <div class="col-md-3">
        <div class="card produk-card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            {{-- GAMBAR --}}
            <div style="height:200px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);">
                @if($p->gambar)
                    <img src="{{ asset('produk/'.$p->gambar) }}" class="w-100 h-100 object-fit-cover">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                        🖼️ No Image
                    </div>
                @endif
            </div>

            {{-- BODY --}}
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="nama-produk">{{ $p->nama_produk }}</h6>
                        <small class="text-muted">
                            <i class="bi bi-tag"></i> {{ $p->kategori->nama_kategori }}
                        </small>
                    </div>
                    @if($p->stok < 5)
                        <span class="badge-stok badge-tipis">⚠️ Tipis</span>
                    @else
                        <span class="badge-stok badge-aman">✅ Aman</span>
                    @endif
                </div>

                <h5 class="harga-produk mb-3">Rp {{ number_format($p->harga) }}</h5>
                <small class="text-muted d-block mb-3">
                    <i class="bi bi-box"></i> Stok : {{ $p->stok }}
                </small>

                {{-- BUTTON --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('pro.edit', $p->id) }}" class="btn btn-action btn-edit w-100 rounded-3">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('pro.destroy', $p->id) }}" method="POST" class="w-100">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-action btn-delete w-100 rounded-3" onclick="return confirm('⚠️ Yakin ingin menghapus produk {{ $p->nama_produk }}?')">
                            <i class="bi bi-trash3"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center text-muted py-5">
        😴 Belum ada produk. Yuk tambah produk dulu!
    </div>
    @endforelse
</div>

{{-- PAGINATION --}}
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <div class="text-muted small">
        Menampilkan {{ $produks->firstItem() ?? 0 }} - {{ $produks->lastItem() ?? 0 }} dari {{ $produks->total() }} produk
    </div>
    <div>
        {{ $produks->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection