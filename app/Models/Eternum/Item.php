<?php

namespace App\Models\Eternum;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends EternumModel
{
    protected $table = 'eternum_share_items';

    protected $casts = [
        'is_two_hand' => 'boolean',
        'is_stackable' => 'boolean',
        'is_sell' => 'boolean',
        'is_give' => 'boolean',
        'is_auction_sellable' => 'boolean',
        'gem_stats' => 'array',
    ];

    public function stats(): HasMany { return $this->hasMany(ItemStat::class, 'share_item_id'); }
    public function requirements(): HasMany { return $this->hasMany(ItemRequirement::class, 'share_item_id'); }
    public function effects(): HasMany { return $this->hasMany(ItemEffect::class, 'share_item_id'); }
    public function contents(): HasMany { return $this->hasMany(ItemContent::class, 'parent_item_id'); }
    public function containedIn(): HasMany { return $this->hasMany(ItemContent::class, 'share_item_id'); }
    public function drops(): HasMany { return $this->hasMany(MonsterDrop::class, 'share_item_id'); }
    public function spellBooks(): HasMany { return $this->hasMany(MagicSkillBook::class, 'share_item_id'); }
    public function questRewards(): HasMany { return $this->hasMany(QuestReward::class, 'share_item_id'); }
    public function skill(): BelongsTo { return $this->belongsTo(Skill::class, 'skill_id'); }
    public function upgradeTo(): BelongsTo { return $this->belongsTo(Item::class, 'upgrade_to_share_item_id'); }
}
