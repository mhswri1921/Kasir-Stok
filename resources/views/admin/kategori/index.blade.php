@extends('layouts.admin')

@section('title', 'Data Kategori')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">Data Kategori</h4>
        <small class="text-muted">
            Kelola kategori produk toko
        </small>
    </div>

    <a href="{{ route('kat.create') }}"
       class="btn btn-success rounded-3 px-4">
        <i class="bi bi-plus-lg"></i> Tambah
    </a>

</div>

{{-- SEARCH --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body">

        <form method="GET" action="{{ route('kat.index') }}">

            <div class="row g-3 align-items-center">

                <div class="col-md-10">
                    <input type="text"
                           name="search"
                           class="form-control rounded-3"
                           placeholder="Cari kategori..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success w-100 rounded-3">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

{{-- LIST KATEGORI --}}
<div class="row g-4">

    @forelse($kategoris as $k)

    <div class="col-md-3 col-sm-6">

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

            {{-- FOTO --}}
            <div style="height:190px; background:#f3f4f6;">

                @if($k->gambar)

                    <img src="{{ asset('kategori/'.$k->gambar) }}"
                         class="w-100 h-100 object-fit-cover">

                @else

                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                        No Image
                    </div>

                @endif

            </div>

            {{-- BODY --}}
            <div class="card-body text-center d-flex flex-column">

                <div class="mb-3">

                    <span class="badge-soft mb-2 d-inline-block">
                        Kategori
                    </span>

                    <h6 class="fw-semibold mb-0">
                        {{ $k->nama_kategori }}
                    </h6>

                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-center gap-2 mt-auto">

                    <a href="{{ route('kat.edit', $k->id) }}"
                       class="btn btn-warning rounded-3 px-3">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form method="POST"
                          action="{{ route('kat.destroy', $k->id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger rounded-3 px-3"
                                onclick="return confirm('Hapus kategori?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <i class="bi bi-folder2-open fs-1 text-muted"></i>

                <h5 class="mt-3 mb-1">
                    Belum Ada Kategori
                </h5>

                <small class="text-muted">
                    Tambahkan kategori pertama kamu ✨
                </small>

            </div>

        </div>

    </div>

    @endforelse

</div>

@endsection