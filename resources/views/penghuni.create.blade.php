
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penghuni Kos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        form {
            background: white;
            padding: 24px;
            border-radius: 8px;
        }
        label {
            display: block;
            margin-top: 14px;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 5px;
        }
        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
        }
        button { background: #198754; color: white; }
        .back { background: #ddd; color: black; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Tambah Penghuni Kos</h1>

    @if ($errors->any())
        <div class="error">
            <p>Periksa kembali data berikut:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penghuni.store') }}" method="POST">
        @csrf

        <label for="nama">Nama Penghuni</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" required>

        <label for="ktp">Nomor KTP (16 digit)</label>
        <input id="ktp" name="ktp" value="{{ old('ktp') }}"
               inputmode="numeric" maxlength="16" required>

        <label for="pekerjaan">Pekerjaan</label>
        <input id="pekerjaan" name="pekerjaan"
               value="{{ old('pekerjaan') }}" required>

        <label for="hp">Nomor HP</label>
        <input id="hp" name="hp" value="{{ old('hp') }}" required>

        <label for="kamar">Nomor Kamar</label>
        <input id="kamar" name="kamar" value="{{ old('kamar') }}">

        <label for="kd_nama">Nama Kontak Darurat</label>
        <input id="kd_nama" name="kd_nama"
               value="{{ old('kd_nama') }}" required>

        <label for="kd_hubungan">Hubungan dengan Penghuni</label>
        <input id="kd_hubungan" name="kd_hubungan"
               value="{{ old('kd_hubungan') }}" required>

        <label for="kd_hp">Nomor HP Darurat</label>
        <input id="kd_hp" name="kd_hp" value="{{ old('kd_hp') }}" required>

        <button type="submit">Simpan Penghuni</button>
        <a class="back" href="{{ route('penghuni.index') }}">Kembali</a>
    </form>
</body>
</html>
