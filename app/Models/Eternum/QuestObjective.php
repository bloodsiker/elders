<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestObjective extends EternumModel
{
    protected $table = 'eternum_quest_objectives';

    protected $casts = [
        'target_ids' => 'array',
    ];

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
    public function quest(): BelongsTo { return $this->belongsTo(Quest::class, 'quest_id'); }
    public function map(): BelongsTo { return $this->belongsTo(Map::class, 'map_id'); }
}
