<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestStage extends EternumModel
{
    protected $table = 'eternum_quest_stages';

    public function completeNpc(): BelongsTo { return $this->belongsTo(Npc::class, 'complete_npc_id'); }
    public function grantItem(): BelongsTo { return $this->belongsTo(Item::class, 'grant_share_item_id'); }
}
