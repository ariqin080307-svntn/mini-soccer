<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // angka-angka buat card di dashboard
        $stats = [
            'lapangan' => Lapangan::count(),
            'hari_ini' => Booking::whereDate('tanggal', today())->where('status', '!=', 'batal')->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'pendapatan' => Booking::whereIn('status', ['dikonfirmasi', 'selesai'])->sum('total_harga'),
        ];

        $terbaru = Booking::with('lapangan')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'terbaru'));
    }
}
