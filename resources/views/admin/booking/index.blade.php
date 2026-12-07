@extends('layouts.admin')

@section('title', 'Data Booking')

@section('content')
@php
    $warna = ['pending' => 'warning', 'dikonfirmasi' => 'primary', 'selesai' => 'success', 'batal' => 'danger'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Data Booking</h3>
        <small class="text-muted">Kelola jadwal dan status pemesanan.</small>
    </div>
    <a href="{{ route('admin.booking.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Booking</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\Booking::STATUS as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Jadwal</th>
                    <th>Lapangan</th>
                    <th>Pemesan</th>
                    <th class="d-none d-lg-table-cell">No HP</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="ps-4 text-nowrap">
                            <div class="fw-semibold">{{ $booking->tanggal->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ substr($booking->jam_mulai, 0, 5) }} · {{ $booking->durasi_jam }} jam</small>
                        </td>
                        <td>{{ $booking->lapangan->nama }}</td>
                        <td>{{ $booking->nama_pemesan }}</td>
                        <td class="d-none d-lg-table-cell">{{ $booking->no_hp }}</td>
                        <td class="text-nowrap">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge rounded-pill text-bg-{{ $warna[$booking->status] ?? 'secondary' }}">{{ \App\Models\Booking::STATUS[$booking->status] }}</span></td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('admin.booking.edit', $booking) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.booking.destroy', $booking) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus booking ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
