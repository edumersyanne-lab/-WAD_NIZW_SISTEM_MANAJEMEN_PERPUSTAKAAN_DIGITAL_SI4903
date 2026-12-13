<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ruangan->nama_ruangan }} | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>{{ $ruangan->nama_ruangan }}</h1>

    @if ($ruangan->gambar)
        <img class="ruangan-preview" src="{{ asset('img/' . $ruangan->gambar) }}" alt="{{ $ruangan->nama_ruangan }}">
    @endif

    <div class="detail-buku">
        <p><strong>Kapasitas:</strong> {{ $ruangan->kapasitas }} orang</p>
        <p><strong>Lantai:</strong> {{ $ruangan->lantai }}</p>
        <p><strong>Fasilitas:</strong> {{ $ruangan->fasilitas }}</p>
    </div>

    <a href="{{ route('peminjaman-ruangan.create', $ruangan->id_ruangan) }}">Ajukan Peminjaman</a>
    |
    <a href="{{ route('ruangan.index') }}">Kembali</a>
</div>

</body>
</html>
