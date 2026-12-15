<?php

use App\Models\RiwayatKolaborasi;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SCRUM-19: jejak (log) aktivitas kolaborasi UMKM - investor - pemerintah.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_kolaborasi', function (Blueprint $table) {
            $table->id('id_riwayat');
            // Sengaja tanpa foreign key: riwayat adalah arsip dan harus tetap ada walau penawaran dihapus.
            $table->unsignedBigInteger('id_penawaran')->nullable()->index();
            $table->string('jenis', 40)->index();
            $table->string('status_sebelum', 40)->nullable();
            $table->string('status_sesudah', 40)->nullable();
            $table->string('aktor_peran', 20)->default('sistem'); // investor | umkm | pemerintah | sistem
            $table->string('aktor_nama', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('perkiraan')->default(false); // true = waktu diperkirakan dari data lama
            $table->timestamp('created_at')->useCurrent()->index();
        });

        // Isi riwayat dari data kolaborasi yang sudah ada supaya halaman tidak kosong.
        RiwayatKolaborasi::imporDariData();
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kolaborasi');
    }
};
