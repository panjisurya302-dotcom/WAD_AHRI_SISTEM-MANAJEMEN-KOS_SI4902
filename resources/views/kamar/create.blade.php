@extends('layouts.app')

@section('title', 'Tambah Kamar Kos - Kos Management')

@section('content')
<div class="container-xl">
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('kamar.index') }}">Kamar</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Tambah Kamar</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card">
                <div class="card-header-flex">
                    <div>
                        <h2 class="card-title-text mb-0">Form Tambah Kamar Baru</h2>
                        <p class="card-subtitle-text mb-0">Masukkan spesifikasi dan harga kamar kos yang tersedia.</p>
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

                <form action="{{ route('kamar.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="tipe_kamar" class="form-label-custom">Tipe Kamar <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="tipe_kamar" name="tipe_kamar" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Kamar VIP / Reguler / Deluxe" required>
                        </div>

                        <div class="col-md-6">
                            <label for="ukuran" class="form-label-custom">Ukuran Ruangan <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="ukuran" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: 3 x 4 m" required>
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label-custom">Harga Sewa / Bulan (Rp) <span class="required-mark">*</span></label>
                            <input type="number" class="form-control-custom" id="harga" name="harga" value="{{ old('harga') }}" min="0" placeholder="Contoh: 850000" required>
                        </div>

                        <div class="col-12">
                            <label for="fasilitas" class="form-label-custom">Fasilitas Kamar <span class="required-mark">*</span></label>
                            <textarea class="form-control-custom" id="fasilitas" name="fasilitas" rows="3" placeholder="Contoh: AC, Kasur Springbed, Lemari Pakaian, Meja Belajar, Kamar Mandi Dalam, WiFi" required>{{ old('fasilitas') }}</textarea>
                            <div class="form-text small">Tuliskan perlengkapan serta keunggulan kamar ini secara terperinci.</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Kamar</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
