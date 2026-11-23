@extends('layouts.app')

@section('title', 'Ubah Data Kamar Kos - Kos Management')

@section('content')
<div class="container-xl">
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('kamar.index') }}">Kamar</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Ubah Kamar</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card">
                <div class="card-header-flex">
                    <div>
                        <h2 class="card-title-text mb-0">Form Ubah Data Kamar</h2>
                        <p class="card-subtitle-text mb-0">Perbarui spesifikasi atau harga unit kamar #{{ $kamar->id }} ({{ $kamar->tipe_kamar }})</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert-custom alert-custom-danger mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <strong>Terdapat kesalahan pada input formulir:</strong>
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="tipe_kamar" class="form-label-custom">Tipe Kamar <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="tipe_kamar" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="ukuran" class="form-label-custom">Ukuran Ruangan <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="ukuran" name="ukuran" value="{{ old('ukuran', $kamar->ukuran) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label-custom">Harga Sewa / Bulan (Rp) <span class="required-mark">*</span></label>
                            <input type="number" class="form-control-custom" id="harga" name="harga" value="{{ old('harga', $kamar->harga) }}" min="0" required>
                        </div>

                        <div class="col-12">
                            <label for="fasilitas" class="form-label-custom">Fasilitas Kamar <span class="required-mark">*</span></label>
                            <textarea class="form-control-custom" id="fasilitas" name="fasilitas" rows="3" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
