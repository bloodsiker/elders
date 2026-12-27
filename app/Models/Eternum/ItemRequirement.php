<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemRequirement extends EternumModel
{
    protected $table = 'eternum_share_item_requirements';

    public function skill(): BelongsTo { return $this->belongsTo(Skill::class, 'skill_id'); }
}
