<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DungeonCheckpointReward extends EternumModel
{
    protected $table = 'eternum_dungeon_checkpoint_rewards';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
}
