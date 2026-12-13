<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas &amp; Area | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Fasilitas &amp; Area</h1>
    <p>Pilih meja atau ruangan yang tersedia untuk diajukan peminjaman.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="ruangan-table">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Meja/Bilik</th>
                    <th>Kapasitas</th>
                    <th>Lantai</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dt_ruang as $ruangan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($ruangan->gambar)
                                <img class="ruangan-image" src="{{ asset('img/' . $ruangan->gambar) }}" alt="{{ $ruangan->nama_ruangan }}">
                            @else
                                -
                            @endif
                        </td>
                        <td><strong>{{ $ruangan->nama_ruangan }}</strong></td>
                        <td>{{ $ruangan->kapasitas }} orang</td>
                        <td>{{ $ruangan->lantai }}</td>
                        <td>{{ $ruangan->fasilitas }}</td>
                        <td>
                            <a href="{{ route('ruangan.show', $ruangan->id_ruangan) }}">Lihat</a>
                            |
                            <a href="{{ route('peminjaman-ruangan.create', $ruangan->id_ruangan) }}">Pinjam</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada fasilitas yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
