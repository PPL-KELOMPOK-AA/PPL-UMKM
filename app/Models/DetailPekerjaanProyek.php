<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPekerjaanProyek extends Model
{
    protected $table = 'detail_pekerjaan_proyek';

    protected $primaryKey = 'id_pekerjaan';

    protected $fillable = [
        'id_proposal',
        'nama_pekerjaan',
        'status',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(
            Proposal::class,
            'id_proposal',
            'id_proposal'
        );
    }
}
