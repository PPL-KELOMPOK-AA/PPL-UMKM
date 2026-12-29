<?php

namespace App\Models\Concerns;

use App\Models\Investor;
use App\Models\Proposal;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToProposalAndInvestor
{
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class, 'id_proposal', 'id_proposal');
    }

    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class, 'id_investor', 'id_investor');
    }
}