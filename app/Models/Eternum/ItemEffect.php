<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemEffect extends EternumModel
{
    protected $table = 'eternum_share_item_effects';

    public function target(): BelongsTo { return $this->belongsTo(Item::class, 'target_share_item_id'); }
}
