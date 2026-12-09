<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_pekerjaan_proyek', function (Blueprint $table) {
            $table->id('id_sub_pekerjaan');
            $table->unsignedBigInteger('id_pekerjaan');
            $table->string('nama_sub_pekerjaan');
            $table->boolean('is_selesai')->default(false);

            $table->foreign('id_pekerjaan')
                ->references('id_pekerjaan')
                ->on('detail_pekerjaan_proyek')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_pekerjaan_proyek');
    }
};
