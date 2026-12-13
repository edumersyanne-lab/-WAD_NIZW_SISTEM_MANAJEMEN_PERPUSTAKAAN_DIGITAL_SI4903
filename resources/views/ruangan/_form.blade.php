<div class="ruangan-form">
    <div class="form-group">
        <label for="nama_ruangan">Nama Meja / Bilik</label>
        <input
            type="text"
            id="nama_ruangan"
            name="nama_ruangan"
            value="{{ old('nama_ruangan', $ruangan->nama_ruangan ?? '') }}"
            maxlength="100"
            placeholder="Masukkan nama tempat"
            required
        >
    </div>

    <div class="form-group">
        <label for="kapasitas">Kapasitas</label>
        <input
            type="text"
            id="kapasitas"
            name="kapasitas"
            value="{{ old('kapasitas', $ruangan->kapasitas ?? '') }}"
            placeholder="Contoh: 6"
            required
        >
    </div>

    <div class="form-group">
        <label for="lantai">Lantai</label>
        <select id="lantai" name="lantai" required>
            @foreach (['Lt. 1', 'Lt. 2', 'Lt. 3'] as $lantai)
                <option
                    value="{{ $lantai }}"
                    @selected(old('lantai', $ruangan->lantai ?? '') === $lantai)
                >
                    {{ $lantai }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="fasilitas">Fasilitas</label>
        <input
            type="text"
            id="fasilitas"
            name="fasilitas"
            value="{{ old('fasilitas', $ruangan->fasilitas ?? '') }}"
            placeholder="Contoh: Wifi, Colokan, Stop Kontak"
            required
        >
    </div>

    <div class="form-group">
        <label for="gambar">{{ isset($ruangan) ? 'Ganti Foto (Opsional)' : 'Foto' }}</label>
        <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" @unless(isset($ruangan)) required @endunless>
    </div>
</div>
