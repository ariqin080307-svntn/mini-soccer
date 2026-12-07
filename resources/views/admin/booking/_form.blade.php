<div class="mb-3">
    <label class="form-label fw-semibold">Lapangan</label>
    <select name="lapangan_id" class="form-select" required>
        <option value="">-- Pilih lapangan --</option>
        @foreach ($lapangans as $item)
            <option value="{{ $item->id }}" @selected(old('lapangan_id', $booking->lapangan_id ?? '') == $item->id)>
                {{ $item->nama }} (Rp {{ number_format($item->harga_per_jam, 0, ',', '.') }}/jam)
            </option>
        @endforeach
    </select>
</div>
<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Nama Pemesan</label>
        <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', $booking->nama_pemesan ?? '') }}" required>
    </div>
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $booking->no_hp ?? '') }}" required>
    </div>
</div>
<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <label class="form-label fw-semibold">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($booking) ? $booking->tanggal->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-6 col-md-4">
        <label class="form-label fw-semibold">Jam Mulai</label>
        <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', isset($booking) ? substr($booking->jam_mulai, 0, 5) : '') }}" required>
    </div>
    <div class="col-6 col-md-4">
        <label class="form-label fw-semibold">Durasi</label>
        <select name="durasi_jam" class="form-select" required>
            @foreach ([1, 2, 3] as $d)
                <option value="{{ $d }}" @selected(old('durasi_jam', $booking->durasi_jam ?? 1) == $d)>{{ $d }} jam</option>
            @endforeach
        </select>
    </div>
</div>
<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select" required>
            @foreach (\App\Models\Booking::STATUS as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $booking->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-4">
    <label class="form-label fw-semibold">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $booking->catatan ?? '') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Simpan</button>
    <a href="{{ route('admin.booking.index') }}" class="btn btn-light border">Batal</a>
</div>
