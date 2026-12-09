<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Katalog Buku</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Perpustakaan Digital</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="dashboard.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="katalog.php">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="anggota.php">Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="penerbit.php">Penerbit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="fasilitas.php">Fasilitas</a>
                    </li>
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Dropdown
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form> -->
            </div>
        </div>
    </nav>

<div class="container">

    <h1>Katalog Buku</h1>

    <p>Temukan berbagai koleksi buku yang tersedia di perpustakaan.</p>

    <div class="form-buku">

        <h2>Tambah Buku</h2>

        
        <form action="/buku/store" method="POST">
            @csrf

            <label>Kode Buku</label>
            <input type="text" name="kode" placeholder="Contoh: BK005" required>

            <label>Nama Buku</label>
            <input type="text" name="nama" placeholder="Masukkan nama buku" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" placeholder="Masukkan penerbit" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun" placeholder="Masukkan tahun" min="1" required>

            <label>Kategori</label>
            <input type="text" name="kategori" placeholder="Contoh: Teknologi" required>

            <label>Status</label>
            <select name="status">
                <option value="Tersedia">Tersedia</option>
                <option value="Dipinjam">Dipinjam</option>
            </select>

            <button type="submit">+ Tambah Buku</button>

        </form>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Nama Buku</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>

        
        @foreach ($buku as $item)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $item->kode }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->penerbit }}</td>
            <td>{{ $item->tahun }}</td>
            <td>{{ $item->kategori }}</td>
            <td>{{ $item->status }}</td>

            <td>
                
                <a href="/buku/edit/{{ $item->id }}">Edit</a>

                {{-- Tombol Hapus --}}
                <form action="/buku/destroy/{{ $item->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus buku ini?')" style="background:none; color:red; border:none; cursor:pointer; padding:0;">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

    
<a class="tombol" href="/buku/detail">Lihat Detail Buku</a> 

</div>

</body>
</html>