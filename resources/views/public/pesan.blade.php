@extends('layouts.app')

@section('title', 'Pesan Lapangan')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Form Pemesanan</h4>
                <p class="text-muted mb-4">Isi data dengan benar. Admin akan mengonfirmasi booking Anda.</p>

                <form method="POST" action="{{ route('pesan.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lapangan</label>
                        <select name="lapangan_id" id="lapangan" class="form-select" required>
                            <option value="">-- Pilih lapangan --</option>
                            @foreach ($lapangans as $l)
                                <option value="{{ $l->id }}" data-harga="{{ $l->harga_per_jam }}"
                                        @selected(old('lapangan_id', request('lapangan')) == $l->id)>
                                    {{ $l->nama }} (Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('tanggal') }}" required>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label fw-semibold">Durasi</label>
                            <select name="durasi_jam" class="form-select" required>
                                @foreach ([1, 2, 3] as $d)
                                    <option value="{{ $d }}" @selected(old('durasi_jam', 1) == $d)>{{ $d }} jam</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-success-subtle rounded-3 p-3 mb-4">
                        <span class="fw-semibold">Estimasi total</span>
                        <span class="fs-5 fw-bold text-success" id="total">Rp 0</span>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-send"></i> Kirim Booking
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // hitung estimasi total langsung di browser: harga lapangan x durasi
    const pilihLapangan = document.getElementById('lapangan');
    const pilihDurasi = document.querySelector('[name=durasi_jam]');
    const outTotal = document.getElementById('total');

    function hitungTotal() {
        const harga = pilihLapangan.selectedOptions[0]?.dataset.harga || 0;
        outTotal.textContent = 'Rp ' + (harga * pilihDurasi.value).toLocaleString('id-ID');
    }

    pilihLapangan.addEventListener('change', hitungTotal);
    pilihDurasi.addEventListener('change', hitungTotal);
    hitungTotal();
</script>
@endsection
