<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pelapor</title>
</head>
<body>
    <h1>Profil Pelapor</h1>

    <h2>Identitas Pelapor</h2>

    <p>Nama: {{ $pelapor['nama'] }}</p>
    <p>Program Studi: {{ $pelapor['program_studi'] }}</p>

    <h2>Jenis Masalah TI</h2>

    <ul>
        @foreach ($jenisMasalah as $masalah)
            <li>{{ $masalah }}</li>
        @endforeach
    </ul>
</body>
</html>
