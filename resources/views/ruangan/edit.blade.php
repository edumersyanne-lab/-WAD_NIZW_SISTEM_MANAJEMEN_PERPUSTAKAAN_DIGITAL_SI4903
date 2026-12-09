<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ruangan | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Edit Ruangan</h1>
    <p>Perbarui data meja atau bilik perpustakaan.</p>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if ($data_ruang->gambar)
        <div class="form-group">
            <label>Foto Saat Ini</label><br>
            <img
                class="ruangan-preview"
                src="{{ asset('img/' . $data_ruang->gambar) }}"
                alt="{{ $data_ruang->nama_ruangan }}"
            >
        </div>
    @endif

    <form method="POST" action="{{ route('ruangan.update', $data_ruang->id_ruangan) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('ruangan._form', ['ruangan' => $data_ruang])
        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('ruangan.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
