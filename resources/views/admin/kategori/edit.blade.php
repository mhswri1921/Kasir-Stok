@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Edit Kategori</h3>
            <small class="text-muted">
                Update data kategori produk
            </small>
        </div>

        <a href="{{ route('kat.index') }}"
           class="btn btn-outline-dark rounded-3">
            ← Kembali
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-body p-4 p-md-5">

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
                  action="{{ route('kat.update', $kategori->id) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- FOTO --}}
                    <div class="col-md-4">

                        <div class="border rounded-4 p-3 bg-light h-100">

                            <label class="fw-semibold mb-3 d-block">
                                Foto Kategori
                            </label>

                            @if($kategori->gambar)

                                <img id="preview"
                                     src="{{ asset('kategori/'.$kategori->gambar) }}"
                                     class="img-fluid rounded-4 mb-3"
                                     style="height:250px; width:100%; object-fit:cover;">

                            @else

                                <img id="preview"
                                     src="https://placehold.co/400x400?text=No+Image"
                                     class="img-fluid rounded-4 mb-3"
                                     style="height:250px; width:100%; object-fit:cover;">

                            @endif

                            <input type="file"
                                   name="gambar"
                                   class="form-control rounded-3"
                                   accept=".jpg,.jpeg,.png,.webp,.avif"
                                   onchange="previewImage(event)">

                            <small class="text-muted mt-2 d-block">
                                Format: JPG, PNG, WEBP, AVIF
                            </small>

                        </div>

                    </div>

                    {{-- FORM --}}
                    <div class="col-md-8">

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Nama Kategori
                            </label>

                            <input type="text"
                                   name="nama_kategori"
                                   class="form-control rounded-3"
                                   value="{{ $kategori->nama_kategori }}"
                                   required>

                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-warning text-white px-4 py-2 rounded-3"
                                    style="position: relative; z-index: 9999;">
                                Update Kategori
                            </button>

                            <a href="{{ route('kat.index') }}"
                               class="btn btn-light border rounded-3 px-4 py-2">
                                Batal
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
function previewImage(event) {

    const image = document.getElementById('preview');

    image.src = URL.createObjectURL(event.target.files[0]);

}
</script>

@endsection