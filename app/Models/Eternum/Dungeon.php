<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dungeon extends EternumModel
{
    protected $table = 'eternum_dungeons';

    protected $casts = [
        'is_clan_boss' => 'boolean',
        'is_endless' => 'boolean',
    ];

    public function stages(): HasMany { return $this->hasMany(DungeonStage::class, 'dungeon_id')->orderBy('number'); }
    public function checkpointRewards(): HasMany { return $this->hasMany(DungeonCheckpointReward::class, 'dungeon_id'); }
    public function entryItem(): BelongsTo { return $this->belongsTo(Item::class, 'entry_share_item_id'); }
    public function map(): BelongsTo { return $this->belongsTo(Map::class, 'map_id'); }
}
