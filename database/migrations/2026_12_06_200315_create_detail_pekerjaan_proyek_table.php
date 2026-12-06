<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pekerjaan_proyek', function (Blueprint $table) {
            $table->id('id_pekerjaan');

            $table->unsignedBigInteger('id_proposal');
            $table->string('nama_pekerjaan');
            $table->enum('status', [
                'selesai',
                'berlangsung',
                'belum_dikerjakan',
            ]);

            $table->foreign('id_proposal')
                ->references('id_proposal')
                ->on('proposals')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pekerjaan_proyek');
    }
};
