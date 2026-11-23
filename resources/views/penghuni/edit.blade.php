@extends('layouts.app')

@section('title', 'Ubah Penghuni Kos - Kos Management')

@section('content')
<div class="container-xl">
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('penghuni.index') }}">Penghuni</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Ubah Penghuni</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="custom-card">
                <div class="card-header-flex">
                    <div>
                        <h2 class="card-title-text mb-0">Form Ubah Penghuni</h2>
                        <p class="card-subtitle-text mb-0">Perbarui data penghuni: {{ $penghuni->nama }}</p>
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

                <form action="{{ route('penghuni.update', $penghuni) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-id-card text-primary me-2"></i>Data Pribadi Penghuni
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama" class="form-label-custom">Nama Lengkap <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="nama" name="nama" value="{{ old('nama', $penghuni->nama) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="ktp" class="form-label-custom">Nomor KTP / NIK (16 digit) <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="ktp" name="ktp" value="{{ old('ktp', $penghuni->ktp) }}" inputmode="numeric" maxlength="16" required>
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan" class="form-label-custom">Pekerjaan / Instansi <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan', $penghuni->pekerjaan) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="hp" class="form-label-custom">Nomor WhatsApp / HP <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="hp" name="hp" value="{{ old('hp', $penghuni->hp) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="kamar" class="form-label-custom">Alokasi Kamar</label>
                            @if(isset($kamars) && $kamars->count() > 0)
                                <select class="form-select-custom" id="kamar" name="kamar">
                                    <option value="">-- Tanpa Alokasi / Kamar Khusus --</option>
                                    @foreach($kamars as $k)
                                        @php
                                            $optionVal = "Kamar #{$k->id} ({$k->tipe_kamar})";
                                        @endphp
                                        <option value="{{ $optionVal }}" @selected(old('kamar', $penghuni->kamar) == $optionVal)>
                                            Kamar #{{ $k->id }} - {{ $k->tipe_kamar }} (Rp {{ number_format($k->harga, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" class="form-control-custom" id="kamar" name="kamar" value="{{ old('kamar', $penghuni->kamar) }}">
                            @endif
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-phone-volume text-danger me-2"></i>Kontak Darurat
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="kd_nama" class="form-label-custom">Nama Kontak Darurat <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="kd_nama" name="kd_nama" value="{{ old('kd_nama', $penghuni->kd_nama) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="kd_hubungan" class="form-label-custom">Hubungan <span class="required-mark">*</span></label>
                            <select class="form-select-custom" id="kd_hubungan" name="kd_hubungan" required>
                                @foreach (['Orang Tua', 'Saudara Kandung', 'Wali', 'Lainnya'] as $rel)
                                    <option value="{{ $rel }}" @selected(old('kd_hubungan', $penghuni->kd_hubungan) == $rel)>{{ $rel }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="kd_hp" class="form-label-custom">Nomor HP Darurat <span class="required-mark">*</span></label>
                            <input type="text" class="form-control-custom" id="kd_hp" name="kd_hp" value="{{ old('kd_hp', $penghuni->kd_hp) }}" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('penghuni.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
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
