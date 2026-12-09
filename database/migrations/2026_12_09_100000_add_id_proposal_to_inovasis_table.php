<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            if (! Schema::hasColumn('inovasis', 'id_proposal')) {
                $table->unsignedBigInteger('id_proposal')->nullable()->unique()->after('id_UMKM');
                $table->foreign('id_proposal')
                    ->references('id_proposal')
                    ->on('proposals')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('inovasis', function (Blueprint $table) {
            if (Schema::hasColumn('inovasis', 'id_proposal')) {
                $table->dropForeign(['id_proposal']);
                $table->dropUnique(['id_proposal']);
                $table->dropColumn('id_proposal');
            }
        });
    }
};
