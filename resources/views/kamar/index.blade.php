@extends('layouts.app')

@section('title', 'Daftar Kamar Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Kamar</span>
            </div>
            <h1 class="page-title">Kelola Kamar Kos</h1>
            <p class="page-subtitle mb-0">Atur ketersediaan unit kamar, spesifikasi ukuran, fasilitas, serta tarif sewa kos.</p>
        </div>
        <div>
            <a href="{{ route('kamar.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kamar Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalKamar = $kamars->count();
        $avgHarga = $kamars->avg('harga') ?? 0;
        $minHarga = $kamars->min('harga') ?? 0;
        $maxHarga = $kamars->max('harga') ?? 0;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Kamar</div>
                    <div class="stat-value">{{ $totalKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-door-open me-1 text-primary"></i> Seluruh tipe kamar tersedia</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-hotel"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rata-Rata Sewa / Bulan</div>
                    <div class="stat-value text-success" style="font-size: 1.4rem;">Rp {{ number_format($avgHarga, 0, ',', '.') }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-coins me-1 text-success"></i> Estimasi tarif rata-rata</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rentang Harga Sewa</div>
                    <div class="stat-value text-primary" style="font-size: 1.25rem;">
                        Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                    </div>
                    <div class="stat-hint"><i class="fa-solid fa-tag me-1 text-primary"></i> Tarif min s/d max</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="custom-card">
        <div class="card-header-flex">
            <div>
                <h3 class="card-title-text mb-0">Daftar Kamar</h3>
                <p class="card-subtitle-text mb-0">Menampilkan seluruh unit kamar kos yang terdaftar di dalam sistem</p>
            </div>
        </div>

        <div class="table-responsive-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 20%;">Tipe Kamar</th>
                        <th style="width: 15%;">Ukuran</th>
                        <th style="width: 20%;">Harga Sewa / Bulan</th>
                        <th style="width: 30%;">Fasilitas Kamar</th>
                        <th style="width: 10%;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kamars as $index => $row)
                        <tr>
                            <td class="text-muted small">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="stat-icon-wrapper stat-icon-blue" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                        <i class="fa-solid fa-door-closed"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $row->tipe_kamar }}</div>
                                        <div class="text-muted small">Unit #{{ $row->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><i class="fa-solid fa-ruler-combined me-1 text-muted"></i>{{ $row->ukuran }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">Rp {{ number_format($row->harga, 0, ',', '.') }}</span>
                                <span class="text-muted small">/bln</span>
                            </td>
                            <td>
                                <div class="text-secondary small">{{ $row->fasilitas }}</div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('kamar.edit', $row->id) }}" class="btn-action btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('kamar.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete" title="Hapus Data">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-door-closed fs-1 d-block mb-3 opacity-25"></i>
                                    <p class="mb-2">Belum ada data kamar terdaftar.</p>
                                    <a href="{{ route('kamar.create') }}" class="btn-primary-custom d-inline-flex">
                                        <i class="fa-solid fa-plus"></i> Tambah Kamar Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
