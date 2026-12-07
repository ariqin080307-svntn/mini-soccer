@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h3 class="fw-bold mb-1">Dashboard</h3>
<p class="text-muted mb-4">Ringkasan data minisoccer hari ini.</p>

<div class="row g-3 g-md-4 mb-4">
    @php
        $kartu = [
            ['Lapangan', $stats['lapangan'], 'geo-alt', 'success'],
            ['Booking Hari Ini', $stats['hari_ini'], 'calendar-check', 'primary'],
            ['Menunggu Konfirmasi', $stats['pending'], 'hourglass-split', 'warning'],
            ['Pendapatan', 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.'), 'cash-stack', 'info'],
        ];
    @endphp
    @foreach ($kartu as [$judul, $nilai, $ikon, $warna])
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <span class="icon-box bg-{{ $warna }}-subtle text-{{ $warna }} mb-3"><i class="bi bi-{{ $ikon }}"></i></span>
                    <div class="small text-muted">{{ $judul }}</div>
                    <div class="fs-5 fw-bold">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Booking Terbaru</h5>
        <a href="{{ route('admin.booking.index') }}" class="small">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Pemesan</th>
                    <th>Lapangan</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $b)
                    <tr>
                        <td class="ps-4">{{ $b->nama_pemesan }}</td>
                        <td>{{ $b->lapangan->nama }}</td>
                        <td class="text-nowrap">{{ $b->tanggal->format('d/m/Y') }}, {{ substr($b->jam_mulai, 0, 5) }}</td>
                        <td><span class="badge rounded-pill text-bg-secondary">{{ \App\Models\Booking::STATUS[$b->status] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
