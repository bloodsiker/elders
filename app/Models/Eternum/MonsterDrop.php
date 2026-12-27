<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonsterDrop extends EternumModel
{
    protected $table = 'eternum_monster_has_items';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
    public function monster(): BelongsTo { return $this->belongsTo(Monster::class, 'monster_id'); }
}
