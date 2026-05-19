@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-body p-4 p-md-5">

            <div class="mb-4">
                <h3 class="fw-bold mb-1">Tambah Produk</h3>
                <small class="text-muted">
                    Tambahkan produk baru ke dalam toko
                </small>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('pro.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- FOTO --}}
                    <div class="col-md-4">

                        <div class="border rounded-4 p-3 text-center bg-light">

                            <img id="preview"
                                 src="https://placehold.co/300x300?text=Preview"
                                 class="img-fluid rounded-4 mb-3"
                                 style="height:250px; object-fit:cover; width:100%;">

                            <input type="file"
                                   name="gambar"
                                   class="form-control rounded-3"
                                   accept="image/*"
                                   onchange="previewImage(event)">

                        </div>

                    </div>

                    {{-- FORM --}}
                    <div class="col-md-8">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input type="text"
                                   name="nama_produk"
                                   class="form-control rounded-3"
                                   placeholder="Masukkan nama produk"
                                   value="{{ old('nama_produk') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Harga
                            </label>

                            <input type="number"
                                   name="harga"
                                   class="form-control rounded-3"
                                   placeholder="Masukkan harga"
                                   value="{{ old('harga') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Stok
                            </label>

                            <input type="number"
                                   name="stok"
                                   class="form-control rounded-3"
                                   placeholder="Masukkan stok"
                                   value="{{ old('stok') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Kategori
                            </label>

                            <select name="kategori_id"
                                    class="form-select rounded-3">

                                <option disabled selected>
                                    -- Pilih Kategori --
                                </option>

                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}">
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <button class="btn btn-dark px-4 py-2 rounded-3">
                            Simpan Produk
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
function previewImage(event){
    const image = document.getElementById('preview');
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>

@endsection