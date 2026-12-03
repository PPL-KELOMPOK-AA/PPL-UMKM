<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regulasi extends Model
{
    use HasFactory;

    protected $table = 'regulasis';
    protected $primaryKey = 'id_regulasi';

    protected $fillable = [
        'judul',
        'jenis_regulasi',
        'deskripsi',
        'tanggal_berlaku',
    ];

    protected $casts = [
        'tanggal_berlaku' => 'date',
    ];

    public function infografisProgres()
    {
        return $this->hasMany(InfografisProgres::class, 'id_regulasi', 'id_regulasi');
    }
}