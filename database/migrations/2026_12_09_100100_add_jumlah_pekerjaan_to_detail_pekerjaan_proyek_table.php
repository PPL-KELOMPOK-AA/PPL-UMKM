<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pekerjaan_proyek', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_pekerjaan_proyek', 'jumlah_pekerjaan')) {
                $table->unsignedInteger('jumlah_pekerjaan')->default(1)->after('nama_pekerjaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_pekerjaan_proyek', function (Blueprint $table) {
            if (Schema::hasColumn('detail_pekerjaan_proyek', 'jumlah_pekerjaan')) {
                $table->dropColumn('jumlah_pekerjaan');
            }
        });
    }
};
