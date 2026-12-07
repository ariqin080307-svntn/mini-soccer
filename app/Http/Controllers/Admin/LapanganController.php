<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index(): View
    {
        $lapangans = Lapangan::latest()->get();

        return view('admin.lapangan.index', compact('lapangans'));
    }

    public function create(): View
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Lapangan::create($this->validateData($request));

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Lapangan $lapangan): View
    {
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan): RedirectResponse
    {
        $lapangan->update($this->validateData($request));

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan): RedirectResponse
    {
        // jangan sampai lapangan yang masih punya booking kehapus
        if ($lapangan->bookings()->exists()) {
            return redirect()->route('admin.lapangan.index')
                ->with('error', 'Lapangan tidak bisa dihapus karena masih memiliki data booking.');
        }

        $lapangan->delete();

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil dihapus.');
    }

    // aturan input form lapangan dipake store & update
    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_rumput' => 'required|in:Sintetis,Vinyl,Alami',
            'harga_per_jam' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);
    }
}
