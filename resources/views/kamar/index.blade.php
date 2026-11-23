@extends('layouts.app')

@section('title', 'Daftar Kamar Kos')

@section('content')
<div class="container-xl">
    <div class="bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="text-dark fw-bold mb-0">Daftar Kamar Kos</h2>
            <a href="{{ route('kamar.create') }}" class="btn btn-success">+ Tambah Kamar</a>
        </div>

        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Tipe Kamar</th>
                    <th>Ukuran</th>
                    <th>Harga Sewa</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kamars as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $row->tipe_kamar }}</td>
                    <td>{{ $row->ukuran }}</td>
                    <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                    <td>{{ $row->fasilitas }}</td>
                    <td class="text-center">
                        <form action="{{ route('kamar.destroy', $row->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data kamar ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada data kamar terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection