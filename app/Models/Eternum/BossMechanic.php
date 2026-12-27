<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BossMechanic extends EternumModel
{
    protected $table = 'eternum_boss_mechanics';

    public function ability(): BelongsTo { return $this->belongsTo(BossAbility::class, 'boss_ability_id'); }
}
