<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    @include('partials.navbar')

    @php
        $role = auth()->user()->role;
    @endphp

    <div class="container">
        <div class="welcome">
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Kamu masuk sebagai {{ $role }}. Pilih menu di bawah untuk mulai.</p>
        </div>

        <div class="cards">
            @if ($role === 'admin')
                <a class="card" href="{{ route('anggota.index') }}">
                    <h3>Data Anggota</h3>
                    <p>Lihat dan kelola data anggota perpustakaan.</p>
                </a>
                <a class="card" href="{{ route('anggota.create') }}">
                    <h3>Tambah Anggota</h3>
                    <p>Daftarkan anggota baru.</p>
                </a>
            @endif

            <a class="card" href="{{ route('buku.index') }}">
                <h3>Katalog Buku</h3>
                <p>Lihat daftar buku dan detailnya.</p>
            </a>

            @if ($role === 'admin')
                <a class="card" href="{{ route('buku.create') }}">
                    <h3>Tambah Buku</h3>
                    <p>Tambahkan buku baru ke katalog.</p>
                </a>
                <a class="card" href="{{ route('ruangan.index') }}">
                    <h3>Fasilitas & Area</h3>
                    <p>Kelola meja, bilik, lantai, dan fasilitas perpustakaan.</p>
                </a>
            @else
                <a class="card" href="{{ route('ruangan.index') }}">
                    <h3>Fasilitas & Area</h3>
                    <p>Lihat meja atau ruangan dan ajukan peminjaman.</p>
                </a>
                <a class="card" href="{{ route('peminjaman-ruangan.index') }}">
                    <h3>Peminjaman Saya</h3>
                    <p>Lihat status dan riwayat peminjaman fasilitas.</p>
                </a>
            @endif
        </div>
    </div>
</body>
</html>