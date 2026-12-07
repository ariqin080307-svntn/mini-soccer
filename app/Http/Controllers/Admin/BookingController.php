<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        // filter status kalau ada ?status= di url
        $bookings = Booking::with('lapangan')
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    public function create(): View
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('admin.booking.create', compact('lapangans'));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] ??= 'pending';

        Booking::create($data);

        return redirect()->route('admin.booking.index')->with('success', 'Booking berhasil dibuat.');
    }

    public function edit(Booking $booking): View
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('admin.booking.edit', compact('booking', 'lapangans'));
    }

    public function update(BookingRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->validated());

        return redirect()->route('admin.booking.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.booking.index')->with('success', 'Booking berhasil dihapus.');
    }
}
