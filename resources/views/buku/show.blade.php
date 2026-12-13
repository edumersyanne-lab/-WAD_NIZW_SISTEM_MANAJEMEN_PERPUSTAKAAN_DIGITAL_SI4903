<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Detail Buku</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="detail-buku">
        <h2>{{ $buku->nama }}</h2>

        <p><strong>Kode Buku:</strong> {{ $buku->kode }}</p>
        <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
        <p><strong>Tahun Terbit:</strong> {{ $buku->tahun }}</p>
        <p><strong>Kategori:</strong> {{ $buku->kategori }}</p>
        <p>
            <strong>Status:</strong>
            <span class="badge {{ $buku->status === 'Tersedia' ? 'badge-ok' : 'badge-out' }}">{{ $buku->status }}</span>
        </p>
    </div>

    <p>
        <a href="{{ route('buku.index') }}">Kembali ke Katalog</a>

        @if (auth()->user()->role === 'admin')
            |
            <a href="{{ route('buku.edit', $buku) }}">Edit Buku</a>
        @endif
    </p>
</div>

</body>
</html>
