<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestReward extends EternumModel
{
    protected $table = 'eternum_quest_rewards';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class, 'location_id'); }
    public function quest(): BelongsTo { return $this->belongsTo(Quest::class, 'quest_id'); }
}
