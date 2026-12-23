<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_umkms', function (Blueprint $table) {
            $table->id('id_rating');
            $table->unsignedBigInteger('id_proposal')->unique();
            $table->unsignedBigInteger('id_investor');
            $table->unsignedBigInteger('id_UMKM');
            $table->unsignedTinyInteger('rating'); // 1 sampai 5
            $table->text('ulasan')->nullable();    // deskripsi singkat opsional
            $table->timestamps();

            $table->foreign('id_proposal')
                ->references('id_proposal')
                ->on('proposals')
                ->cascadeOnDelete();

            $table->foreign('id_investor')
                ->references('id_investor')
                ->on('investors')
                ->cascadeOnDelete();

            $table->foreign('id_UMKM')
                ->references('id_UMKM')
                ->on('umkms')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_umkms');
    }
};