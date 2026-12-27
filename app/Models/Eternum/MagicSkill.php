<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MagicSkill extends EternumModel
{
    protected $table = 'eternum_magic_skills';

    protected $casts = [
        'is_passive' => 'boolean',
    ];

    public function effects(): HasMany { return $this->hasMany(MagicSkillEffect::class, 'magic_skill_id'); }
    public function requirements(): HasMany { return $this->hasMany(MagicSkillRequirement::class, 'magic_skill_id'); }
    public function books(): HasMany { return $this->hasMany(MagicSkillBook::class, 'magic_skill_id'); }
    public function skill(): BelongsTo { return $this->belongsTo(Skill::class, 'skill_id'); }
    public function upgrades(): BelongsTo { return $this->belongsTo(MagicSkill::class, 'upgrades_skill_id'); }
}
