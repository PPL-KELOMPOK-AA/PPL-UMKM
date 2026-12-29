<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\BelongsToProposalAndInvestor;

class RatingUmkm extends Model
{
    use BelongsToProposalAndInvestor;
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

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_UMKM', 'id_UMKM');
    }
}