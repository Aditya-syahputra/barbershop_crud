<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->onDelete('restrict');
            $table->foreignId('id_layanan')->constrained('layanan')->onDelete('restrict');
            $table->foreignId('id_tukang')->constrained('tukang_pangkas')->onDelete('restrict');
            $table->date('tanggal_pesan');
            $table->time('jam_pesan');
            $table->enum('status', ['Menunggu', 'Dikerjakan', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('pemesanan');
    }
};