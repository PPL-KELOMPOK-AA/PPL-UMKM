<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RatingUmkm extends Model
{
    protected $table = 'rating_umkms';

    protected $primaryKey = 'id_rating';

    protected $fillable = [
        'id_proposal',
        'id_investor',
        'id_UMKM',
        'rating',
        'ulasan',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class, 'id_proposal', 'id_proposal');
    }

    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class, 'id_investor', 'id_investor');
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_UMKM', 'id_UMKM');
    }
}