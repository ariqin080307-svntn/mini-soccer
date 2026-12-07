<div class="mb-3">
    <label class="form-label fw-semibold">Nama Lapangan</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $lapangan->nama ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $lapangan->alamat ?? '') }}</textarea>
</div>
<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Jenis Rumput</label>
        <select name="jenis_rumput" class="form-select" required>
            @foreach (['Sintetis', 'Vinyl', 'Alami'] as $jenis)
                <option value="{{ $jenis }}" @selected(old('jenis_rumput', $lapangan->jenis_rumput ?? '') === $jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Harga per Jam (Rp)</label>
        <input type="number" name="harga_per_jam" min="0" class="form-control" value="{{ old('harga_per_jam', $lapangan->harga_per_jam ?? '') }}" required>
    </div>
</div>
<div class="mb-4">
    <label class="form-label fw-semibold">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $lapangan->deskripsi ?? '') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Simpan</button>
    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-light border">Batal</a>
</div>
