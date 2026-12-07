<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // halaman utama, tampilkan semua lapangan
    public function home(): View
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('public.home', compact('lapangans'));
    }

    public function pesan(): View
    {
        $lapangans = Lapangan::orderBy('nama')->get();

        return view('public.pesan', compact('lapangans'));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        // booking dari publik otomatis pending, nunggu admin konfirmasi
        $data['status'] = 'pending';

        Booking::create($data);

        return redirect()->route('pesan')->with('success', 'Booking terkirim! Silakan tunggu konfirmasi dari admin.');
    }
}
