@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height:75vh;">

    <div class="card border-0 shadow-sm rounded-4 p-4" style="width:100%; max-width:450px;">

        <h4 class="text-center mb-3">Tambah Kategori</h4>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <form method="POST"
              action="{{ route('kat.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       placeholder="Contoh: Makanan">
            </div>

            <div class="mb-3">
                <label>Gambar Kategori</label>
                <input type="file"
                       name="gambar"
                       class="form-control">
            </div>

            <button class="btn btn-success w-100 rounded-3">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection