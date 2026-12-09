<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Saya | Digital Library</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangan.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="content">
    <h1>Peminjaman Saya</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="ruangan-table">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Fasilitas</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->ruangan?->nama_ruangan ?? '-' }}</td>
                        <td>{{ $item->tanggal_mulai->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->tanggal_selesai->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'disetujui' ? 'badge-ok' : 'badge-out' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            @if (in_array($item->status, ['menunggu', 'disetujui']))
                                <form
                                    action="{{ route('peminjaman-ruangan.cancel', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Batalkan peminjaman ini?')"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">Batalkan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada pengajuan peminjaman.</td>
                    </tr>
                @endforelse
        </tbody>
    </div>
</div>

</body>
</html>
