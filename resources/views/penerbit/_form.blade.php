<div class="penerbit-form">
    <div class="form-group">
        <label for="nama_penerbit">Nama Penerbit</label>
        <input
            type="text"
            id="nama_penerbit"
            name="nama_penerbit"
            value="{{ old('nama_penerbit', $penerbit->nama_penerbit ?? '') }}"
            maxlength="255"
            placeholder="Masukkan nama penerbit"
            required
        >
    </div>

    <div class="form-group">
        <label for="kontak">Kontak</label>
        <input
            type="text"
            id="kontak"
            name="kontak"
            value="{{ old('kontak', $penerbit->kontak ?? '') }}"
            maxlength="255"
            placeholder="Masukkan nomor telepon atau email"
            required
        >
    </div>

    <div class="form-group">
        <label for="sales">Sales</label>
        <input
            type="text"
            id="sales"
            name="sales"
            value="{{ old('sales', $penerbit->sales ?? '') }}"
            maxlength="255"
            placeholder="Masukkan nama sales"
            required
        >
    </div>

    <div class="form-group">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" required>{{ old('alamat', $penerbit->alamat ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="wilayah">Wilayah</label>
        <input
            type="text"
            id="wilayah"
            name="wilayah"
            value="{{ old('wilayah', $penerbit->wilayah ?? '') }}"
            maxlength="255"
            placeholder="Masukkan wilayah"
            required
        >
    </div>
</div>
