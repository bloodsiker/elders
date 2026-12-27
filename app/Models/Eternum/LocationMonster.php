<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LocationMonster extends EternumModel
{
    protected $table = 'eternum_location_has_monsters';

    public function location(): BelongsTo { return $this->belongsTo(Location::class, 'location_id'); }
    public function monster(): BelongsTo { return $this->belongsTo(Monster::class, 'monster_id'); }
}
