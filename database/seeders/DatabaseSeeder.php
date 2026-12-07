<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        // akun admin buat login ke /admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@minisoccer.test',
            'password' => Hash::make('admin123'),
        ]);

        // dua lapangan sama dua booking buat contoh biar gak kosong
        $a = Lapangan::create([
            'nama' => 'Lapangan A',
            'alamat' => 'Jl. Merdeka No. 10, Semarang',
            'jenis_rumput' => 'Sintetis',
            'harga_per_jam' => 150000,
            'deskripsi' => 'Lapangan indoor dengan rumput sintetis berkualitas, cocok untuk latihan dan turnamen.',
        ]);

        $b = Lapangan::create([
            'nama' => 'Lapangan B',
            'alamat' => 'Jl. Pemuda No. 25, Semarang',
            'jenis_rumput' => 'Vinyl',
            'harga_per_jam' => 120000,
            'deskripsi' => 'Lapangan outdoor dengan lantai vinyl, nyaman untuk main santai bersama teman.',
        ]);

        Booking::create([
            'lapangan_id' => $a->id,
            'nama_pemesan' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '18:00',
            'durasi_jam' => 2,
            'status' => 'dikonfirmasi',
        ]);

        Booking::create([
            'lapangan_id' => $b->id,
            'nama_pemesan' => 'Andi Pratama',
            'no_hp' => '081298765432',
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '16:00',
            'durasi_jam' => 1,
            'status' => 'pending',
        ]);
    }
}
