<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Npc extends EternumModel
{
    protected $table = 'eternum_npcs';

    protected $casts = [
        'hide_location' => 'boolean',
    ];

    public function location(): BelongsTo { return $this->belongsTo(Location::class, 'location_id'); }
    public function startQuests(): HasMany { return $this->hasMany(Quest::class, 'start_npc_id'); }
    public function completeQuests(): HasMany { return $this->hasMany(Quest::class, 'complete_npc_id'); }
}
