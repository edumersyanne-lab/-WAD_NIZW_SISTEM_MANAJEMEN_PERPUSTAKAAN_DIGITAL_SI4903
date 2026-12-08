<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Digital Library</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f3f9;
            color: #1f2937;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #b30000;
            color: #fff;
            margin: 16px 20px;
            padding: 12px 32px;
            border-radius: 10px;
        }
        .navbar a { color: #fff; text-decoration: none; margin-right: 18px; font-size: 15px; }
        .navbar a:hover { text-decoration: underline; }
        .navbar-user { font-size: 13px; margin-right: 12px; }
        .btn-nav {
            background: #fff;
            color: #b30000;
            border: 0;
            padding: 6px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        .container { max-width: 1000px; margin: 32px auto; padding: 0 20px; }
        .welcome { margin-bottom: 24px; }
        .welcome h1 { margin: 0 0 6px; font-size: 26px; color: #b30000; }
        .welcome p { margin: 0; color: #6b7280; }
        .cards { display: flex; flex-wrap: wrap; gap: 16px; }
        .card {
            flex: 0 1 230px;
            display: block;
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            text-decoration: none;
            color: inherit;
            border: 1px solid #e5e7eb;
            border-top: 4px solid #b30000;
            transition: transform .15s, box-shadow .15s;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(179, 0, 0, .15); }
        .card h3 { margin: 0 0 6px; font-size: 17px; color: #b30000; }
        .card p { margin: 0; font-size: 14px; color: #6b7280; }
    </style>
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
            @endif
        </div>
    </div>
</body>
</html>