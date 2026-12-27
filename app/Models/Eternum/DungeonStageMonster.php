<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DungeonStageMonster extends EternumModel
{
    protected $table = 'eternum_dungeon_stage_monsters';

    public function monster(): BelongsTo { return $this->belongsTo(Monster::class, 'monster_id'); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class, 'location_id'); }
}
