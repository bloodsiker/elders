<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonsterEffect extends EternumModel
{
    protected $table = 'eternum_monster_effects';

    protected $casts = [
        'trigger_on_hit' => 'boolean',
    ];

    public function effect(): BelongsTo { return $this->belongsTo(Effect::class, 'effect_id'); }
}
