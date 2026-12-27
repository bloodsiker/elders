<?php

/*
|--------------------------------------------------------------------------
| Games registry
|--------------------------------------------------------------------------
| Every game lives under its own URL prefix (/{slug}/...) and has its own
| route names ({slug}.*). The default game is rendered on the site root "/".
| "sections" drive the header navigation; "match" lists route names that
| highlight the section.
*/

return [

    'default' => 'eternum',

    'games' => [

        'eternum' => [
            'name' => 'Вечность',
            'full_name' => 'Вечность (Eternum)',
            'tagline' => 'Браузерная фэнтези MMORPG',
            'site_url' => 'https://eternum-rpg.com',
            'hero_image' => 'front/assets/images/eternum-hero.jpg',
            'logo' => 'front/assets/images/eternum-logo.webp',
            'seo_suffix' => 'Вечность (Eternum)',
            'sections' => [
                ['route' => 'eternum.monsters', 'label' => 'Монстры', 'icon' => 'skull', 'match' => ['eternum.monsters', 'eternum.monster']],
                ['route' => 'eternum.items', 'label' => 'Предметы', 'icon' => 'package', 'match' => ['eternum.items', 'eternum.item']],
                ['route' => 'eternum.maps', 'label' => 'Карты', 'icon' => 'map', 'match' => ['eternum.maps', 'eternum.map', 'eternum.location']],
                ['route' => 'eternum.npcs', 'label' => 'НПС', 'icon' => 'users', 'match' => ['eternum.npcs', 'eternum.npc']],
                ['route' => 'eternum.quests', 'label' => 'Квесты', 'icon' => 'scroll', 'match' => ['eternum.quests', 'eternum.quest']],
                ['route' => 'eternum.dungeons', 'label' => 'Подземелья', 'icon' => 'castle', 'match' => ['eternum.dungeons', 'eternum.dungeon']],
                ['route' => 'eternum.magic', 'label' => 'Магия', 'icon' => 'sparkle', 'match' => ['eternum.magic', 'eternum.spell', 'eternum.effects']],
            ],
        ],

        'skazanie' => [
            'name' => 'Сказание',
            'full_name' => 'Сказание (Тэйл)',
            'tagline' => 'Текстовая браузерная RPG',
            'site_url' => 'http://s.bbgam.com/?164788',
            'hero_image' => 'front/assets/images/header-bg1.jpg',
            'logo' => null,
            'seo_suffix' => 'Сказание (Тэйл)',
            'sections' => [
                ['route' => 'skazanie.maps', 'label' => 'Карты', 'icon' => 'map', 'match' => ['skazanie.maps', 'skazanie.location']],
                ['route' => 'skazanie.monsters', 'label' => 'Монстры', 'icon' => 'skull', 'match' => ['skazanie.monsters', 'skazanie.monster', 'skazanie.monster.details']],
                ['route' => 'skazanie.nps', 'label' => 'НПС', 'icon' => 'users', 'match' => ['skazanie.nps']],
                ['route' => 'skazanie.items', 'label' => 'Предметы', 'icon' => 'package', 'match' => ['skazanie.items', 'skazanie.item.details']],
                ['route' => 'skazanie.artifacts', 'label' => 'Артефакты', 'icon' => 'gem', 'match' => ['skazanie.artifacts']],
                ['route' => 'skazanie.quests', 'label' => 'Квесты', 'icon' => 'scroll', 'match' => ['skazanie.quests', 'skazanie.quest', 'skazanie.quest.category', 'skazanie.search']],
            ],
        ],

    ],
];
