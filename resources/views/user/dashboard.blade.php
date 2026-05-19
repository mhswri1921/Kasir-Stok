@extends('layouts.admin')

@section('title', 'Dashboard User')

@section('content')

<div class="container-fluid py-2">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h2 class="fw-bold mb-1">
                Dashboard User
            </h2>

            <small class="text-muted">
                Daftar produk yang tersedia di toko
            </small>
        </div>

        <div class="badge rounded-pill bg-success px-4 py-2 fs-6">
            Total Produk : {{ $produks->count() }}
        </div>

    </div>

    {{-- SEARCH --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <div class="position-relative">

                <i class="bi bi-search position-absolute"
                   style="left:18px; top:50%; transform:translateY(-50%); color:#9ca3af;"></i>

                <input type="text"
                       id="searchProduk"
                       class="form-control rounded-4 border-0 bg-light ps-5 py-3"
                       placeholder="Cari produk...">

            </div>

        </div>
    </div>

    {{-- PRODUK --}}
    <div class="row g-4" id="produkContainer">

        @forelse($produks as $p)

        <div class="col-xl-3 col-lg-4 col-md-6 produk-item">

            <div class="card produk-card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                {{-- IMAGE --}}
                <div style="height:220px; background:#f3f4f6;">

                    @if($p->gambar)
                        <img src="{{ asset('produk/'.$p->gambar) }}"
                             class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted fw-semibold">
                            No Image
                        </div>
                    @endif

                </div>

                {{-- BODY --}}
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start mb-2">

                        <div>
                            <h5 class="fw-bold mb-1 produk-name">
                                {{ $p->nama_produk }}
                            </h5>

                            <small class="text-muted">
                                {{ $p->kategori->nama_kategori }}
                            </small>
                        </div>

                        @if($p->stok < 5)
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                Tipis
                            </span>
                        @else
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                Aman
                            </span>
                        @endif

                    </div>

                    <h4 class="fw-bold mb-3">
                        Rp {{ number_format($p->harga) }}
                    </h4>

                    <div class="d-flex justify-content-between align-items-center">

                        <small class="text-muted">
                            Stok : {{ $p->stok }}
                        </small>

                        <span class="badge text-dark bg-light border">
                            {{ $p->kategori->nama_kategori }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="text-center py-5 text-muted">
            Produk belum tersedia 😴
        </div>

        @endforelse

    </div>

</div>

<style>
.produk-card{
    transition:.25s;
}

.produk-card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 30px rgba(0,0,0,.08)!important;
}
</style>

<script>
document.getElementById('searchProduk')
.addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document.querySelectorAll('.produk-item')
    .forEach(function(item){

        let nama = item.querySelector('.produk-name')
        .innerText
        .toLowerCase();

        item.style.display = nama.includes(value)
            ? 'block'
            : 'none';

    });

});
</script>

@endsection