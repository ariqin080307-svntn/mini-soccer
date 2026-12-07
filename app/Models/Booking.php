<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Booking extends Model
{
    // daftar status booking biar gak ketulis manual di mana-mana
    public const STATUS = [
        'pending' => 'Pending',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    protected $fillable = [
        'lapangan_id',
        'nama_pemesan',
        'no_hp',
        'tanggal',
        'jam_mulai',
        'durasi_jam',
        'total_harga',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    // total harga dihitung otomatis setiap kali booking disimpan
    protected static function booted(): void
    {

        static::saving(function (Booking $booking) {
            $booking->total_harga = Lapangan::findOrFail($booking->lapangan_id)->harga_per_jam * $booking->durasi_jam;
        });
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }

    // cek jadwal baru tabrakan sama booking lain atau nggak (yang batal gak dihitung)
    public static function bentrok(int $lapanganId, string $tanggal, string $jam, int $durasi, ?int $abaikanId = null): bool
    {
        $mulai = Carbon::parse("$tanggal $jam");
        $selesai = $mulai->copy()->addHours($durasi);

        return static::where('lapangan_id', $lapanganId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', 'batal')
            ->when($abaikanId, fn ($q) => $q->whereKeyNot($abaikanId))
            ->get()
            ->contains(function (Booking $lain) use ($mulai, $selesai) {
                $mulaiLain = Carbon::parse($lain->tanggal->format('Y-m-d') . ' ' . $lain->jam_mulai);
                $selesaiLain = $mulaiLain->copy()->addHours($lain->durasi_jam);

                return $mulai->lt($selesaiLain) && $selesai->gt($mulaiLain);
            });
    }
}
