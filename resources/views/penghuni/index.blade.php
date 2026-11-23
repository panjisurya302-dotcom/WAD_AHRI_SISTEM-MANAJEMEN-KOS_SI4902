@extends('layouts.app')

@section('title', 'Data Penghuni Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Penghuni</span>
            </div>
            <h1 class="page-title">Manajemen Penghuni Kos</h1>
            <p class="page-subtitle mb-0">Kelola informasi penghuni kos, nomor kontak darurat, serta penempatan kamar secara terintegrasi.</p>
        </div>
        <div>
            <a href="{{ route('penghuni.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Penghuni Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalPenghuni = $penghunis->count();
        $assignedKamar = $penghunis->whereNotNull('kamar')->where('kamar', '!=', '')->count();
        $unassignedKamar = $totalPenghuni - $assignedKamar;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Penghuni</div>
                    <div class="stat-value">{{ $totalPenghuni }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-users me-1 text-primary"></i> Penghuni terdaftar</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-id-card"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Terpasang Kamar</div>
                    <div class="stat-value text-success">{{ $assignedKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-door-open me-1 text-success"></i> Memiliki alokasi kamar</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-bed"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Belum Alokasi Kamar</div>
                    <div class="stat-value text-secondary">{{ $unassignedKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> Kamar belum terdata</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-slate">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="custom-card">
        <div class="card-header-flex">
            <div>
                <h3 class="card-title-text mb-0">Daftar Penghuni Aktif</h3>
                <p class="card-subtitle-text mb-0">Menampilkan data diri dan kontak darurat penghuni kos</p>
            </div>
        </div>

        <div class="table-responsive-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">Nama & NIK</th>
                        <th style="width: 15%;">Pekerjaan</th>
                        <th style="width: 15%;">Kontak Penghuni</th>
                        <th style="width: 12%;">Kamar</th>
                        <th style="width: 18%;">Kontak Darurat</th>
                        <th style="width: 10%;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penghunis as $index => $penghuni)
                        <tr>
                            <td class="text-muted small">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-circle" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($penghuni->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $penghuni->nama }}</div>
                                        <div class="text-muted small"><i class="fa-regular fa-id-card me-1"></i>{{ $penghuni->ktp }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $penghuni->pekerjaan }}</span>
                            </td>
                            <td>
                                <div class="text-dark"><i class="fa-solid fa-phone me-1 text-primary small"></i>{{ $penghuni->hp }}</div>
                            </td>
                            <td>
                                @if($penghuni->kamar)
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                        <i class="fa-solid fa-door-closed me-1"></i>{{ $penghuni->kamar }}
                                    </span>
                                @else
                                    <span class="text-muted small"><em>Belum ada</em></span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <span class="fw-medium text-dark">{{ $penghuni->kd_nama }}</span>
                                    <span class="text-muted">({{ $penghuni->kd_hubungan }})</span>
                                </div>
                                <div class="text-muted small">
                                    <i class="fa-solid fa-phone-volume me-1 text-danger"></i>{{ $penghuni->kd_hp }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('penghuni.edit', $penghuni) }}" class="btn-action btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('penghuni.destroy', $penghuni) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penghuni ini?');">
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
                                    <i class="fa-solid fa-users-slash fs-1 d-block mb-3 opacity-25"></i>
                                    <p class="mb-2">Belum ada data penghuni kos yang terdaftar.</p>
                                    <a href="{{ route('penghuni.create') }}" class="btn-primary-custom d-inline-flex">
                                        <i class="fa-solid fa-plus"></i> Tambah Penghuni Pertama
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
