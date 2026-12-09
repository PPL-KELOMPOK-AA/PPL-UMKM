<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubPekerjaanProyek extends Model
{
    protected $table = 'sub_pekerjaan_proyek';

    protected $primaryKey = 'id_sub_pekerjaan';

    protected $fillable = [
        'id_pekerjaan',
        'nama_sub_pekerjaan',
        'is_selesai',
    ];

    protected $casts = [
        'is_selesai' => 'boolean',
    ];

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPekerjaanProyek::class,
            'id_pekerjaan',
            'id_pekerjaan'
        );
    }
}
