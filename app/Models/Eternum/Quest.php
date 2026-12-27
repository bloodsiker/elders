<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quest extends EternumModel
{
    protected $table = 'eternum_quests';

    public function startNpc(): BelongsTo { return $this->belongsTo(Npc::class, 'start_npc_id'); }
    public function completeNpc(): BelongsTo { return $this->belongsTo(Npc::class, 'complete_npc_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(Quest::class, 'parent_quest_id'); }
    public function after(): BelongsTo { return $this->belongsTo(Quest::class, 'after_quest_id'); }
    public function stages(): HasMany { return $this->hasMany(QuestStage::class, 'quest_id')->orderBy('order'); }
    public function objectives(): HasMany { return $this->hasMany(QuestObjective::class, 'quest_id'); }
    public function rewards(): HasMany { return $this->hasMany(QuestReward::class, 'quest_id'); }
}
