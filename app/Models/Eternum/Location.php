<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends EternumModel
{
    protected $table = 'eternum_locations';

    protected $casts = [
        'is_locked' => 'boolean',
    ];

    public const DIRECTIONS = ['north' => 'Север', 'south' => 'Юг', 'west' => 'Запад', 'east' => 'Восток', 'up' => 'Вверх', 'down' => 'Вниз'];

    /** Locations are identified by number in lists: names repeat within a map. */
    public function number(): string
    {
        return '№ ' . $this->id;
    }

    /** This location highlighted on the game's public map. */
    public function gameMapUrl(): ?string
    {
        return $this->map?->gameUrl($this->id);
    }

    public function map(): BelongsTo { return $this->belongsTo(Map::class, 'map_id'); }
    public function dungeon(): BelongsTo { return $this->belongsTo(Dungeon::class, 'dungeon_id'); }
    public function monsters(): BelongsToMany { return $this->belongsToMany(Monster::class, 'eternum_location_has_monsters', 'location_id', 'monster_id')->distinct(); }
    public function npcs(): HasMany { return $this->hasMany(Npc::class, 'location_id'); }

    /** @return array<string, Location> direction => neighbour */
    public function exits(): array
    {
        $ids = array_filter(array_map(fn ($dir) => $this->{$dir}, array_keys(self::DIRECTIONS)));
        $neighbours = Location::whereIn('id', $ids)->get()->keyBy('id');
        $exits = [];
        foreach (array_keys(self::DIRECTIONS) as $dir) {
            if ($this->{$dir} && $neighbours->has($this->{$dir})) {
                $exits[$dir] = $neighbours[$this->{$dir}];
            }
        }

        return $exits;
    }
}
