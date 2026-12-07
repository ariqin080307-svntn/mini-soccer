@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<section class="hero shadow mb-5">
    <h1 class="fw-bold display-6">Main Minisoccer Jadi Lebih Mudah</h1>
    <p class="lead opacity-75 mb-4">Pilih lapangan favoritmu, lihat harganya, lalu pesan jadwal dalam hitungan menit.</p>
    <a href="{{ route('pesan') }}" class="btn btn-light btn-lg fw-semibold text-success">
        <i class="bi bi-calendar-plus"></i> Pesan Sekarang
    </a>
</section>

<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h4 class="fw-bold mb-0">Lapangan Kami</h4>
        <small class="text-muted">{{ $lapangans->count() }} lapangan tersedia</small>
    </div>
</div>

<div class="row g-4">
    @forelse ($lapangans as $lapangan)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-hover h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="icon-box bg-success-subtle text-success"><i class="bi bi-trophy"></i></span>
                        <span class="badge rounded-pill text-bg-light border">{{ $lapangan->jenis_rumput }}</span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $lapangan->nama }}</h5>
                    <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> {{ $lapangan->alamat }}</p>
                    <p class="small text-secondary flex-grow-1">{{ $lapangan->deskripsi }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <span class="fs-5 fw-bold text-success">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</span>
                            <small class="text-muted">/ jam</small>
                        </div>
                        <a href="{{ route('pesan', ['lapangan' => $lapangan->id]) }}" class="btn btn-success btn-sm px-3">Pesan</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info mb-0">Belum ada lapangan.</div></div>
    @endforelse
</div>
@endsection
