@php($statusList = ['Tersedia', 'Dipinjam'])

<p>
    <label>Kode Buku</label><br>
    <input type="text" name="kode" value="{{ old('kode', $buku->kode ?? '') }}" placeholder="Contoh: BK005" required>
</p>

<p>
    <label>Nama Buku</label><br>
    <input type="text" name="nama" value="{{ old('nama', $buku->nama ?? '') }}" placeholder="Masukkan nama buku" required>
</p>

<p>
    <label>Penerbit</label><br>
    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}" placeholder="Masukkan penerbit" required>
</p>

<p>
    <label>Tahun Terbit</label><br>
    <input type="number" name="tahun" value="{{ old('tahun', $buku->tahun ?? '') }}" placeholder="Contoh: 2020" min="1000" max="{{ date('Y') }}" required>
</p>

<p>
    <label>Kategori</label><br>
    <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori ?? '') }}" placeholder="Contoh: Teknologi" required>
</p>

<p>
    <label>Status</label><br>
    <select name="status" required>
        @foreach ($statusList as $status)
            <option value="{{ $status }}" {{ old('status', $buku->status ?? 'Tersedia') == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>
</p>
