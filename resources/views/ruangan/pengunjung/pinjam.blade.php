<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam {{ $ruangan->nama_ruangan }} | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Ajukan Peminjaman</h1>
    <p><strong>Fasilitas:</strong> {{ $ruangan->nama_ruangan }} - {{ $ruangan->lantai }}</p>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('peminjaman-ruangan.store', $ruangan->id_ruangan) }}">
        @csrf

        <div class="ruangan-form">
            <div class="form-group">
                <label for="tanggal_mulai">Tanggal &amp; Jam Mulai</label>
                <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal &amp; Jam Selesai</label>
                <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
            </div>

            <div class="form-group">
                <label for="tujuan">Tujuan Peminjaman</label>
                <input type="text" id="tujuan" name="tujuan" value="{{ old('tujuan') }}" maxlength="255" placeholder="Contoh: Diskusi kelompok" required>
            </div>
        </div>

        <button type="submit">Kirim Pengajuan</button>
        <a href="{{ route('ruangan.show', $ruangan->id_ruangan) }}">Kembali</a>
    </form>
</div>

</body>
</html>
