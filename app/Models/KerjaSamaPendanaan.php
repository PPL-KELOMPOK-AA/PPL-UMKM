<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investor;
use App\Models\Umkm;
use App\Models\InfografisProgres;

class KerjaSamaPendanaan extends Model
{
    protected $table = 'kerja_sama_pendanaans';

    protected $primaryKey = 'id_kerja_sama';

    protected $fillable = [
        'dana_disepakati',
        'tanggal_mulai',
        'tanggal_selesai',
        'id_investor',
        'id_UMKM',
    ];

    protected $casts = [
        'dana_disepakati' => 'decimal:0',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function investor()
    {
        return $this->belongsTo(
            Investor::class,
            'id_investor',
            'id_investor'
        );
    }

    public function umkm()
    {
        return $this->belongsTo(
            Umkm::class,
            'id_UMKM',
            'id_UMKM'
        );
    }

    public function infografis()
    {
        return $this->hasMany(
            InfografisProgres::class,
            'id_kerja_sama',
            'id_kerja_sama'
        );
    }
}
