<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemContent extends EternumModel
{
    protected $table = 'eternum_share_item_has_items';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(Item::class, 'parent_item_id'); }
}
