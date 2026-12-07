@extends('layouts.admin')

@section('title', 'Data Lapangan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Data Lapangan</h3>
        <small class="text-muted">Kelola lapangan yang tampil di website.</small>
    </div>
    <a href="{{ route('admin.lapangan.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Lapangan</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama</th>
                    <th class="d-none d-md-table-cell">Alamat</th>
                    <th>Rumput</th>
                    <th>Harga/Jam</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lapangans as $lapangan)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $lapangan->nama }}</td>
                        <td class="d-none d-md-table-cell text-muted">{{ $lapangan->alamat }}</td>
                        <td><span class="badge text-bg-light border">{{ $lapangan->jenis_rumput }}</span></td>
                        <td class="text-nowrap">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('admin.lapangan.edit', $lapangan) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.lapangan.destroy', $lapangan) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus lapangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data lapangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
