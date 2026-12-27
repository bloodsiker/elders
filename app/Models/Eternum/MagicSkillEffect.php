<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MagicSkillEffect extends EternumModel
{
    protected $table = 'eternum_magic_skill_effects';

    public function effect(): BelongsTo { return $this->belongsTo(Effect::class, 'effect_id'); }
}
