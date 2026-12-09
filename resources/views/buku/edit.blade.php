<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Edit Buku</h1>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('buku.update', $buku) }}">
        @csrf
        @method('PUT')

        @include('buku._form')

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
