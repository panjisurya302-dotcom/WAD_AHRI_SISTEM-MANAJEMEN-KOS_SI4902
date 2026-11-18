<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penghuni</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f9f9f9;
    color: #333;
}

h1 {
    text-align: center;
}

nav {
    margin-bottom: 15px;
}

nav a {
    margin-right: 10px;
    text-decoration: none;
    color: #333;
}

nav a:hover {
    text-decoration: underline;
}

.btn {
    display: inline-block;
    background-color: #4CAF50;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    margin-bottom: 15px;
    border-radius: 3px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
}

th {
    background-color: #eee;
}

body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f9f9f9;
    color: #333;
}

h1 {
    text-align: center;
}

h3 {
    margin-top: 20px;
}

nav {
    margin-bottom: 15px;
}

nav a {
    margin-right: 10px;
    text-decoration: none;
    color: #333;
}

nav a:hover {
    text-decoration: underline;
}

.btn {
    display: inline-block;
    background-color: #4CAF50;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    margin-bottom: 15px;
    border-radius: 3px;
    border: none;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
}

th {
    background-color: #eee;
}

form {
    max-width: 500px;
}

.form-group {
    margin-bottom: 10px;
}

label {
    display: block;
    margin-bottom: 3px;
}

input, select {
    width: 100%;
    padding: 6px;
    border: 1px solid #ccc;
}
    </style>
</head>
<body>
    <h1>Data Penghuni Kos</h1>

  <a href="{{ route('penghuni.create') }}" class="btn">+ Tambah Penghuni</a>
 
 <table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>KTP</th>
            <th>Pekerjaan</th>
            <th>HP</th>
            <th>Kamar</th>
            <th>Kontak Darurat</th>
            <th>Hubungan</th>
            <th>HP Darurat</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($penghunis as $penghuni)
            <tr>
                <td>{{ $penghuni->nama }}</td>
                <td>{{ $penghuni->ktp }}</td>
                <td>{{ $penghuni->pekerjaan }}</td>
                <td>{{ $penghuni->hp }}</td>
                <td>{{ $penghuni->kamar ?: '-' }}</td>
                <td>{{ $penghuni->kd_nama }}</td>
                <td>{{ $penghuni->kd_hubungan }}</td>
                <td>{{ $penghuni->kd_hp }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>