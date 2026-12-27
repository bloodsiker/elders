<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Map extends EternumModel
{
    protected $table = 'eternum_maps';

    protected $casts = [
        'is_listed' => 'boolean',
    ];

    public function parent(): BelongsTo { return $this->belongsTo(Map::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Map::class, 'parent_id'); }
    public function locations(): HasMany { return $this->hasMany(Location::class, 'map_id'); }

    /** Public map page in the game itself (several maps may share one physical map, i.e. one slug). */
    public function gameUrl(?int $highlightLocationId = null): ?string
    {
        if (empty($this->slug)) {
            return null;
        }
        $url = rtrim(config('games.games.eternum.site_url'), '/') . '/map/' . rawurlencode($this->slug);

        return $highlightLocationId ? $url . '?highlight_location=' . $highlightLocationId . '#' . $highlightLocationId : $url;
    }

    public function imageUrl(): ?string { return \App\Support\Eternum::asset($this->profile_image); }
}
