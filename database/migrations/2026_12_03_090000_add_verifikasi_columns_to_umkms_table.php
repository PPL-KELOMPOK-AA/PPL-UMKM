<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            // Alasan penolakan dari pemerintah (ditampilkan ke UMKM)
            $table->text('catatan_verifikasi')->nullable()->after('status_verifikasi');
            // Kapan & siapa yang memutuskan verifikasi (jejak audit)
            $table->timestamp('tanggal_verifikasi')->nullable()->after('catatan_verifikasi');
            $table->string('diverifikasi_oleh', 255)->nullable()->after('tanggal_verifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn(['catatan_verifikasi', 'tanggal_verifikasi', 'diverifikasi_oleh']);
        });
    }
};
