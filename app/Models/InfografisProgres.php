<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfografisProgres extends Model
{
    protected $table = 'infografis_progres';

    protected $primaryKey = 'id_infografis';

    protected $fillable = [
        'nama_proposal',
        'deskripsi_progres',
        'dana_terealisasi',
        'persen_progres',
        'id_UMKM',
        'id_investor',
        'id_regulasi',
        'id_kerja_sama',
    ];

    protected $casts = [
        'dana_terealisasi' => 'decimal:0',
        'persen_progres' => 'decimal:0',
    ];
}
