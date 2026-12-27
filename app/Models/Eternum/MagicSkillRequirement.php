<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MagicSkillRequirement extends EternumModel
{
    protected $table = 'eternum_magic_skill_requirements';

    public function skill(): BelongsTo { return $this->belongsTo(Skill::class, 'skill_id'); }
}
