<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penerbit | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/penerbit.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Data Penerbit</h1>
    <p>Kelola informasi penerbit buku perpustakaan.</p>

    @if (session('pesan'))
        <div class="alert alert-success">
            @switch(session('pesan'))
                @case('tambah')
                    Data penerbit berhasil ditambahkan.
                    @break
                @case('edit')
                    Data penerbit berhasil diperbarui.
                    @break
                @case('hapus')
                    Data penerbit berhasil dihapus.
                    @break
            @endswitch
        </div>
    @endif

    <p><a href="{{ route('penerbit.create') }}">+ Tambah Penerbit</a></p>

    <div class="penerbit-table">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penerbit</th>
                    <th>Kontak</th>
                    <th>Sales</th>
                    <th>Alamat</th>
                    <th>Wilayah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penerbits as $penerbit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penerbit->nama_penerbit }}</td>
                        <td>{{ $penerbit->kontak }}</td>
                        <td>{{ $penerbit->sales }}</td>
                        <td>{{ $penerbit->alamat }}</td>
                        <td>{{ $penerbit->wilayah }}</td>
                        <td>
                            <div class="penerbit-actions">
                                <a class="button-secondary" href="{{ route('penerbit.edit', $penerbit) }}">Edit</a>
                                <form
                                    action="{{ route('penerbit.destroy', $penerbit) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus penerbit ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data penerbit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
