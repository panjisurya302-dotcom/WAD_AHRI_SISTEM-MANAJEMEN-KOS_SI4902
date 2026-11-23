@extends('layouts.app')

@section('title', 'Tambah Kamar Kos')

@section('content')
<div class="container bg-white p-4 rounded shadow-sm" style="max-width: 600px;">
    <h2 class="text-dark fw-bold mb-3">Form Tambah Kamar</h2>
    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Tipe Kamar:</label>
            <input type="text" class="form-control" name="tipe_kamar" placeholder="Contoh: Reguler / VIP" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Ukuran Ruangan:</label>
            <input type="text" class="form-control" name="ukuran" placeholder="Contoh: 3 x 4 m" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Harga Sewa:</label>
            <input type="number" class="form-control" name="harga" placeholder="Contoh: 800000" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Fasilitas:</label>
            <textarea class="form-control" name="fasilitas" rows="3" placeholder="Contoh: Kasur, Lemari, AC" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kamar</button>
        <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection