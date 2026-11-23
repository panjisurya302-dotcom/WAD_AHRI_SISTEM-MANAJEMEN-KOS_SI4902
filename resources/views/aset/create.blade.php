@extends('layouts.app')

@section('title', 'Tambah Aset Kos - Kos Management')

@section('content')
<div class="container-xl">
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('aset.index') }}">Aset</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Tambah Aset</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card">
                <div class="card-header-flex">
                    <div>
                        <h2 class="card-title-text mb-0">Form Tambah Aset Baru</h2>
                        <p class="card-subtitle-text mb-0">Masukkan data inventaris perlengkapan dan sarana kos.</p>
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

                <form action="{{ route('aset.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama" class="form-label-custom">Nama Barang <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: AC Daikin 1 PK / Kasur Springbed" required>
                        </div>

                        <div class="col-md-6">
                            <label for="kategori" class="form-label-custom">Kategori <span class="required-mark">*</span></label>
                            <select class="form-select-custom" id="kategori" name="kategori" required>
                                @foreach (['Elektronik', 'Furnitur', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('kategori') == $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="merek" class="form-label-custom">Merek / Seri</label>
                            <input type="text" class="form-control-custom" id="merek" name="merek" value="{{ old('merek') }}" placeholder="Contoh: Sharp / Olympic / Panasonic">
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah" class="form-label-custom">Jumlah Unit <span class="required-mark">*</span></label>
                            <input type="number" class="form-control-custom" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="lokasi" class="form-label-custom">Lokasi Penempatan</label>
                            @if(isset($kamars) && $kamars->count() > 0)
                                <input type="text" class="form-control-custom" id="lokasi" name="lokasi" list="lokasiOptions" value="{{ old('lokasi') }}" placeholder="Contoh: Kamar 101 / Dapur Bersama">
                                <datalist id="lokasiOptions">
                                    <option value="Dapur Bersama"></option>
                                    <option value="Lobi Utama"></option>
                                    <option value="Gudang"></option>
                                    @foreach($kamars as $km)
                                        <option value="Kamar #{{ $km->id }} ({{ $km->tipe_kamar }})"></option>
                                    @endforeach
                                </datalist>
                            @else
                                <input type="text" class="form-control-custom" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Kamar 101 / Ruang Tamu">
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="kondisi" class="form-label-custom">Kondisi Fisik <span class="required-mark">*</span></label>
                            <select class="form-select-custom" id="kondisi" name="kondisi" required>
                                @foreach (['Baik', 'Cukup', 'Rusak'] as $c)
                                    <option value="{{ $c }}" @selected(old('kondisi') == $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label-custom">Catatan / Keterangan</label>
                            <textarea class="form-control-custom" id="catatan" name="catatan" rows="3" placeholder="Informasi tambahan atau riwayat pengadaan...">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Aset</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
