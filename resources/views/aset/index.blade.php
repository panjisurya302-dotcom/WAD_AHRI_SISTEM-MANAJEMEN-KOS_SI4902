@extends('layouts.app')

@section('title', 'Kelola Inventaris Aset Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Aset</span>
            </div>
            <h1 class="page-title">Inventaris Aset & Sarana Kos</h1>
            <p class="page-subtitle mb-0">Catat, pantau kondisi fisik, dan kelola alokasi perlengkapan kos secara transparan.</p>
        </div>
        <div>
            <a href="{{ route('aset.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Aset Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalAset = $asets->sum('jumlah');
        $kondisiBaik = $asets->where('kondisi', 'Baik')->sum('jumlah');
        $kondisiCukup = $asets->where('kondisi', 'Cukup')->sum('jumlah');
        $kondisiRusak = $asets->where('kondisi', 'Rusak')->sum('jumlah');
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Aset</div>
                    <div class="stat-value">{{ $totalAset }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-boxes-stacked me-1 text-primary"></i> Semua barang inventaris</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-cubes"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Baik</div>
                    <div class="stat-value text-success">{{ $kondisiBaik }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-check me-1 text-success"></i> Berfungsi optimal</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Cukup</div>
                    <div class="stat-value text-warning">{{ $kondisiCukup }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-triangle-exclamation me-1 text-warning"></i> Perlu perhatian/servis</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-wrench"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Rusak</div>
                    <div class="stat-value text-danger">{{ $kondisiRusak }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-xmark me-1 text-danger"></i> Perlu perbaikan/ganti</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-slate">
                    <i class="fa-solid fa-circle-exclamation text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="custom-card">
        <div class="card-header-flex">
            <div>
                <h3 class="card-title-text mb-0">Daftar Barang Inventaris</h3>
                <p class="card-subtitle-text mb-0">Pencatatan kode unik, lokasi, dan kondisi fisik peralatan kos</p>
            </div>
        </div>

        <div class="table-responsive-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">Kode</th>
                        <th style="width: 25%;">Nama Barang & Merek</th>
                        <th style="width: 15%;">Kategori</th>
                        <th style="width: 15%;">Lokasi</th>
                        <th style="width: 10%;" class="text-center">Jumlah</th>
                        <th style="width: 11%;">Kondisi</th>
                        <th style="width: 12%;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asets as $aset)
                        <tr>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-dark border font-monospace px-2 py-1">
                                    {{ $aset->kode }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $aset->nama_barang }}</div>
                                @if($aset->merek)
                                    <div class="text-muted small"><i class="fa-solid fa-tag me-1"></i>{{ $aset->merek }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $aset->kategori }}</span>
                            </td>
                            <td>
                                <div class="text-secondary small">
                                    <i class="fa-solid fa-location-dot me-1 text-primary"></i>{{ $aset->lokasi ?: 'Gudang / Umum' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold">{{ $aset->jumlah }}</span> <span class="text-muted small">unit</span>
                            </td>
                            <td>
                                @if($aset->kondisi === 'Baik')
                                    <span class="status-pill status-aktif">
                                        <span class="status-pill-dot"></span> Baik
                                    </span>
                                @elseif($aset->kondisi === 'Cukup')
                                    <span class="status-pill status-cuti">
                                        <span class="status-pill-dot"></span> Cukup
                                    </span>
                                @else
                                    <span class="status-pill status-nonaktif" style="color: var(--danger-solid); border-color: var(--danger-border); background: var(--danger-bg);">
                                        <span class="status-pill-dot" style="background-color: var(--danger-solid);"></span> Rusak
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('aset.show', $aset) }}" class="btn-action btn-action-view" title="Detail Aset">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('aset.edit', $aset) }}" class="btn-action btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('aset.destroy', $aset) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?');">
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
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-boxes-stacked fs-1 d-block mb-3 opacity-25"></i>
                                    <p class="mb-2">Belum ada barang inventaris kos yang terdaftar.</p>
                                    <a href="{{ route('aset.create') }}" class="btn-primary-custom d-inline-flex">
                                        <i class="fa-solid fa-plus"></i> Tambah Aset Pertama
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
