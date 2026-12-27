<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\HasMany;

class DungeonStage extends EternumModel
{
    protected $table = 'eternum_dungeon_stages';

    public function monsters(): HasMany { return $this->hasMany(DungeonStageMonster::class, 'dungeon_stage_id'); }
}
