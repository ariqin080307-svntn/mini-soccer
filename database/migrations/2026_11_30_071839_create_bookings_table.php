<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lapangan_id')->constrained('lapangans')->restrictOnDelete();
            $table->string('nama_pemesan', 100);
            $table->string('no_hp', 20);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->unsignedTinyInteger('durasi_jam');
            $table->unsignedInteger('total_harga');
            $table->enum('status', ['pending', 'dikonfirmasi', 'selesai', 'batal'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
