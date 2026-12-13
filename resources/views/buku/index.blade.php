<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Katalog Buku</h1>
    <p>Temukan berbagai koleksi buku yang tersedia di perpustakaan.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('buku.index') }}" class="search-form">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, nama, penerbit, atau kategori...">
        <button type="submit">Cari</button>
        @if ($q !== '')
            <a href="{{ route('buku.index') }}">Reset</a>
        @endif
    </form>

    @if (auth()->user()->role === 'admin')
        <p><a href="{{ route('buku.create') }}">+ Tambah Buku</a></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Buku</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->tahun }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        <span class="badge {{ $item->status === 'Tersedia' ? 'badge-ok' : 'badge-out' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('buku.show', $item) }}">Detail</a>

                        @if (auth()->user()->role === 'admin')
                            |
                            <a href="{{ route('buku.edit', $item) }}">Edit</a>
                            |
                            <form
                                action="{{ route('buku.destroy', $item) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">{{ $q !== '' ? 'Buku tidak ditemukan.' : 'Belum ada data buku.' }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
