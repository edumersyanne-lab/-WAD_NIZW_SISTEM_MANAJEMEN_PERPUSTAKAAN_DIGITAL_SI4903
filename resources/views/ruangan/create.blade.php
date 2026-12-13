<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ruangan | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Tambah Ruangan</h1>
    <p>Tambahkan meja atau bilik baru di perpustakaan.</p>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('ruangan.store') }}" enctype="multipart/form-data">
        @csrf
        @include('ruangan._form')
        <button type="submit">Simpan Ruangan</button>
        <a href="{{ route('ruangan.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
