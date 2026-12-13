<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penerbit | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/penerbit.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Edit Penerbit</h1>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('penerbit.update', $penerbit) }}">
        @csrf
        @method('PUT')
        @include('penerbit._form')

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('penerbit.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
