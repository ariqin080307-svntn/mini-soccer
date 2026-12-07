<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // aturan input form booking; tanggal dari publik harus hari ini ke atas
        return [
            'lapangan_id' => 'required|exists:lapangans,id',
            'nama_pemesan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',

            'tanggal' => $this->routeIs('pesan.store') ? 'required|date|after_or_equal:today' : 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'durasi_jam' => 'required|integer|between:1,3',
            'status' => 'nullable|in:' . implode(',', array_keys(Booking::STATUS)),
            'catatan' => 'nullable|string|max:500',
        ];
    }

    // setelah validasi dasar lolos, cek manual jadwalnya bentrok atau nggak
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            if (Booking::bentrok(
                (int) $this->lapangan_id,
                $this->tanggal,
                $this->jam_mulai,
                (int) $this->durasi_jam,
                $this->route('booking')?->id
            )) {
                $v->errors()->add('jam_mulai', 'Jadwal bentrok dengan booking lain di lapangan ini.');
            }
        });
    }
}
