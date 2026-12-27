<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemStat extends EternumModel
{
    protected $table = 'eternum_share_item_stats';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
}
