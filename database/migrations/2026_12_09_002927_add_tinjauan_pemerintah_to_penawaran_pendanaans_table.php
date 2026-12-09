<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penawaran_pendanaans', function (Blueprint $table) {
            $table->text('catatan_pemerintah')->nullable()->after('status');
            $table->json('regulasi_terpenuhi')->nullable()->after('catatan_pemerintah');
            $table->timestamp('ditinjau_pada')->nullable()->after('regulasi_terpenuhi');
            $table->string('ditinjau_oleh', 255)->nullable()->after('ditinjau_pada');
        });
    }

    public function down(): void
    {
        Schema::table('penawaran_pendanaans', function (Blueprint $table) {
            $table->dropColumn([
                'catatan_pemerintah',
                'regulasi_terpenuhi',
                'ditinjau_pada',
                'ditinjau_oleh',
            ]);
        });
    }
};