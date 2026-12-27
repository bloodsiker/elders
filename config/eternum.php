<?php

/*
|--------------------------------------------------------------------------
| «Вечность» (Eternum) import
|--------------------------------------------------------------------------
| `php artisan eternum:import` copies the game's reference data from the
| "source" connection (a snapshot of the game DB, see scripts/eternum-sync.sh)
| into local tables named "eternum_<source table>".
|
| Only whitelisted tables/columns are copied. Drop chances and boss respawn
| times are intentionally NOT imported (they must stay secret).
| Translatable JSON columns
| ({"ru": "...", "uk": "..."}) are flattened to plain Russian text, falling
| back to the "*_legacy" column. Tables are swapped atomically only after
| every table was copied successfully, so a failed import never leaves the
| site half-updated.
*/

return [

    'source_connection' => env('ETERNUM_SOURCE_CONNECTION', 'eternum_source'),

    // Public base URL of the game: images stored as "items/x.webp" live under /storage
    'asset_url' => env('ETERNUM_ASSET_URL', 'https://eternum-rpg.com'),

    'locale' => 'ru',
    'fallback_locale' => 'uk',

    'table_prefix' => 'eternum_',

    'tables' => [

        // ---------- Items ----------
        'share_items' => [
            'columns' => ['id', 'type', 'slot', 'rarity', 'name', 'description', 'image', 'price', 'diamond_price',
                'is_two_hand', 'is_stackable', 'is_sell', 'is_give', 'is_auction_sellable', 'skill_id', 'skill_lvl',
                'element', 'gem_stats', 'upgrade_to_share_item_id', 'innate_passive_type', 'innate_passive_value',
                'tool_family', 'quiver_capacity', 'container_capacity', 'count_use', 'expire'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
            'where' => 'is_active = 1',
        ],
        'share_item_stats' => [
            'columns' => ['id', 'share_item_id', 'stat_type', 'value', 'value_type'],
        ],
        'share_item_requirements' => [
            'columns' => ['id', 'share_item_id', 'type', 'stat_key', 'skill_id', 'min_value'],
        ],
        'share_item_effects' => [
            'columns' => ['id', 'share_item_id', 'effect_type', 'value', 'value_type', 'duration_seconds', 'target_share_item_id'],
        ],
        'share_item_has_items' => [
            'columns' => ['id', 'parent_item_id', 'share_item_id', 'min_count', 'max_count'],
        ],

        // ---------- Monsters ----------
        'monsters' => [
            'columns' => ['id', 'name', 'description', 'image', 'thumbnail', 'lvl', 'hp', 'armor', 'dodge', 'critical',
                'min_dmg', 'max_dmg', 'attack_type', 'attack_style', 'monster_type', 'magic_attack', 'magic_resistance',
                'aggression', 'passive_type', 'passive_value', 'exp', 'min_money', 'max_money', 'is_boss',
                'element', 'element_power', 'element_resists'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
            'where' => 'is_training_dummy = 0',
        ],
        'monster_has_items' => [
            'columns' => ['id', 'monster_id', 'share_item_id', 'min_count', 'max_count'],
        ],
        'location_has_monsters' => [
            'columns' => ['id', 'location_id', 'monster_id', 'aggression'],
        ],
        'monster_effects' => [
            'columns' => ['id', 'monster_id', 'effect_id', 'chance', 'duration_seconds', 'power_percent', 'trigger_on_hit'],
        ],
        'boss_phases' => [
            'columns' => ['id', 'monster_id', 'phase_number', 'hp_threshold', 'stats_modifiers', 'description'],
            'translate' => ['description' => 'description_legacy'],
        ],
        'boss_abilities' => [
            'columns' => ['id', 'slug', 'mechanic_type', 'name', 'description', 'icon'],
            'translate' => ['name' => null, 'description' => null],
        ],
        'boss_mechanics' => [
            'columns' => ['id', 'monster_id', 'boss_ability_id', 'mechanic_type', 'image', 'trigger_hp_percent', 'trigger_turn', 'priority'],
            'where' => 'is_active = 1',
        ],

        // ---------- World ----------
        'maps' => [
            'columns' => ['id', 'parent_id', 'name', 'slug', 'profile_image', 'is_listed', 'resp_location_id'],
            'translate' => ['name' => 'name_legacy'],
        ],
        'locations' => [
            'columns' => ['id', 'map_id', 'dungeon_id', 'name', 'description', 'image', 'north', 'south', 'east', 'west', 'up', 'down', 'is_locked'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
        ],
        'npcs' => [
            'columns' => ['id', 'location_id', 'name', 'description', 'image', 'thumbnail', 'hide_location'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
            'where' => 'is_active = 1',
        ],

        // ---------- Quests ----------
        'quests' => [
            'columns' => ['id', 'title', 'description', 'type', 'start_npc_id', 'complete_npc_id', 'parent_quest_id', 'after_quest_id', 'reset_period'],
            'translate' => ['title' => 'title_legacy', 'description' => 'description_legacy'],
            'where' => 'is_active = 1',
        ],
        'quest_stages' => [
            'columns' => ['id', 'quest_id', 'complete_npc_id', 'order', 'title', 'description', 'stage_type', 'wait_duration_seconds', 'grant_share_item_id', 'grant_amount'],
            'translate' => ['title' => 'title_legacy', 'description' => 'description_legacy'],
        ],
        'quest_objectives' => [
            'columns' => ['id', 'quest_id', 'stage_id', 'map_id', 'type', 'target_type', 'target_id', 'target_ids', 'share_item_id', 'required_amount', 'description'],
            'translate' => ['description' => 'description_legacy'],
        ],
        'quest_rewards' => [
            'columns' => ['id', 'quest_id', 'type', 'amount', 'share_item_id', 'location_id', 'reputation_id'],
        ],

        // ---------- Dungeons ----------
        'dungeons' => [
            'columns' => ['id', 'name', 'description', 'tier', 'type', 'entry_share_item_id', 'max_players', 'cooldown_type',
                'cooldown_seconds', 'time_limit_seconds', 'min_level', 'is_clan_boss', 'map_id', 'wave_count', 'is_endless',
                'boss_every', 'checkpoint_every'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
            'where' => 'is_active = 1',
        ],
        'dungeon_stages' => [
            'columns' => ['id', 'dungeon_id', 'number', 'name', 'time_limit_seconds', 'completion_type', 'spawn_type', 'total_monsters', 'next_stage_id'],
            'translate' => ['name' => 'name_legacy'],
        ],
        'dungeon_stage_monsters' => [
            'columns' => ['id', 'dungeon_stage_id', 'location_id', 'monster_id', 'quantity', 'weight'],
        ],
        'dungeon_checkpoint_rewards' => [
            'columns' => ['id', 'dungeon_id', 'every_waves', 'wave_from', 'wave_to', 'share_item_id', 'amount'],
        ],

        // ---------- Magic ----------
        'magic_skills' => [
            'columns' => ['id', 'name', 'slug', 'description', 'image', 'level', 'skill_id', 'upgrades_skill_id', 'type', 'mana_cost',
                'min_damage', 'max_damage', 'power_coefficient', 'base_healing', 'cooldown', 'target_type', 'is_passive'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
        ],
        'magic_skill_effects' => [
            'columns' => ['id', 'magic_skill_id', 'effect_id', 'chance', 'duration_seconds', 'power_percent', 'power_basis'],
        ],
        'magic_skill_requirements' => [
            'columns' => ['id', 'magic_skill_id', 'type', 'stat_key', 'skill_id', 'min_value'],
        ],
        'magic_skill_books' => [
            'columns' => ['id', 'share_item_id', 'magic_skill_id'],
        ],
        'effects' => [
            'columns' => ['id', 'name', 'slug', 'type', 'active_type', 'description', 'image', 'chance', 'is_stackable', 'max_stacks',
                'tick_interval', 'duration', 'value_per_tick', 'stat_modifiers', 'is_dispellable'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
        ],
        'skills' => [
            'columns' => ['id', 'name', 'type', 'description'],
            'translate' => ['name' => 'name_legacy', 'description' => 'description_legacy'],
        ],
    ],
];
