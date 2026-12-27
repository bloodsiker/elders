<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MagicSkillBook extends EternumModel
{
    protected $table = 'eternum_magic_skill_books';

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'share_item_id'); }
    public function spell(): BelongsTo { return $this->belongsTo(MagicSkill::class, 'magic_skill_id'); }
}
