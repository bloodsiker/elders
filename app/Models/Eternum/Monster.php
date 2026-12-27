<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Monster extends EternumModel
{
    protected $table = 'eternum_monsters';

    protected $casts = [
        'is_boss' => 'boolean',
        'element_resists' => 'array',
    ];

    public function drops(): HasMany { return $this->hasMany(MonsterDrop::class, 'monster_id'); }
    public function locations(): BelongsToMany { return $this->belongsToMany(Location::class, 'eternum_location_has_monsters', 'monster_id', 'location_id')->distinct(); }
    public function effects(): HasMany { return $this->hasMany(MonsterEffect::class, 'monster_id'); }
    public function phases(): HasMany { return $this->hasMany(BossPhase::class, 'monster_id')->orderBy('phase_number'); }
    public function mechanics(): HasMany { return $this->hasMany(BossMechanic::class, 'monster_id')->orderBy('priority'); }
}
