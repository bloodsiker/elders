<?php

namespace App\Support;

/**
 * Labels and helpers for «Вечность» data. Russian labels mirror the game's own
 * enums (ShareItemStatType, ItemRarity, ShareItemType, ShareItemSlot, Element…).
 */
class Eternum
{
    /** Absolute URL for an image path as stored in the game DB. */
    public static function asset(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $base = rtrim(config('eternum.asset_url'), '/');

        return str_starts_with($path, '/') ? $base . $path : $base . '/storage/' . $path;
    }

    /**
     * Game texts may contain a little HTML (<br>, <p>, <b class="blue">…).
     * Keep a small whitelist of tags with only "class"/"title" attributes; drop everything else.
     */
    public static function richText(?string $text): \Illuminate\Support\HtmlString
    {
        if ($text === null || trim($text) === '') {
            return new \Illuminate\Support\HtmlString('');
        }
        if (! str_contains($text, '<')) {
            return new \Illuminate\Support\HtmlString(nl2br(e($text)));
        }

        $html = strip_tags($text, '<br><p><b><strong><i><em><span><ul><ol><li>');
        $html = preg_replace_callback('/<(\/?)([a-z]+)([^>]*)>/i', function (array $m) {
            if ($m[1] === '/') {
                return '</' . strtolower($m[2]) . '>';
            }
            $attrs = '';
            if (preg_match('/\sclass\s*=\s*"([\w\s-]*)"/i', $m[3], $c)) {
                $attrs .= ' class="' . e($c[1]) . '"';
            }
            if (preg_match('/\stitle\s*=\s*"([^"]*)"/i', $m[3], $t)) {
                $attrs .= ' title="' . e(html_entity_decode($t[1])) . '"';
            }

            return '<' . strtolower($m[2]) . $attrs . '>';
        }, $html);

        return new \Illuminate\Support\HtmlString($html);
    }

    public static function label(string $group, ?string $key): string
    {
        if ($key === null || $key === '') {
            return '—';
        }

        return self::LABELS[$group][$key] ?? $key;
    }

    public static function rarityColor(?string $rarity): ?string
    {
        return self::RARITY_COLORS[$rarity] ?? null;
    }

    public static function elementColor(?string $element): ?string
    {
        return self::ELEMENT_COLORS[$element] ?? null;
    }

    /** Groups of item types shown as filter chips on the items page. */
    public const ITEM_GROUPS = [
        'weapon' => ['label' => 'Оружие', 'types' => ['weapon', 'shield', 'quiver', 'arrow']],
        'armor' => ['label' => 'Броня', 'types' => ['armor', 'helmet', 'shoulder', 'forearm', 'legging', 'chain_armor', 'cloak', 'shoes', 'gloves', 'belt', 'bag']],
        'jewelry' => ['label' => 'Украшения', 'types' => ['ring', 'earring', 'necklace', 'artifact', 'gem', 'precious_gem', 'mount', 'rune', 'rune_key', 'element_stone']],
        'consumable' => ['label' => 'Расходники', 'types' => ['potion', 'scroll', 'eat', 'book', 'recipe']],
        'resource' => ['label' => 'Ресурсы', 'types' => ['resource', 'plant', 'fish', 'wood', 'mushroom', 'tool', 'trade_goods']],
        'quest' => ['label' => 'Квестовые и ключи', 'types' => ['quest', 'key', 'lockpick', 'treasure_map', 'treasure_map_fragment', 'boss_manual']],
        'other' => ['label' => 'Сундуки и прочее', 'types' => ['chest', 'container', 'gift', 'holiday_gift', 'souvenir', 'combo_cube', 'misc']],
    ];

    public static function itemGroup(?string $type): string
    {
        foreach (self::ITEM_GROUPS as $key => $group) {
            if (in_array($type, $group['types'], true)) {
                return $key;
            }
        }

        return 'other';
    }

    public const RARITY_COLORS = [
        'common' => '#9aa3b2',
        'uncommon' => '#5fbf3f',
        'rare' => '#6f8bff',
        'epic' => '#c070e0',
        'legendary' => '#ff5a4f',
        'heroic' => '#fa8a2e',
    ];

    public const ELEMENT_COLORS = [
        'fire' => '#e2603a',
        'water' => '#4f9be6',
        'earth' => '#b08a45',
        'air' => '#5fc0b2',
        'dark' => '#9a6ad0',
        'light' => '#e0b93a',
    ];

    public const LABELS = [
        'stat' => [
            'attack_min' => 'Атака мин.', 'attack_max' => 'Атака макс.', 'armor' => 'Броня', 'bag_slot' => 'Слот сумки',
            'belt_slot' => 'Слот пояса', 'agility' => 'Ловкость', 'intuition' => 'Интуиция', 'wisdom' => 'Мудрость',
            'intelligence' => 'Интеллект', 'dodge' => 'Уворот', 'critical' => 'Критический удар', 'magic_attack' => 'Магическая атака',
            'magic_resistance' => 'Маг. сопротивление', 'magic_critical' => 'Шанс маг. крита', 'hp_max' => 'Уровень жизни',
            'crit_damage' => 'Сила крит. удара', 'magic_crit_damage' => 'Сила маг. крит. удара', 'endurance' => 'Выносливость',
            'block_chance' => 'Шанс блока щитом', 'block_flat' => 'Блок щитом', 'block_percent' => 'Блок щитом',
            'mana_barrier' => 'Магический барьер', 'accuracy' => 'Меткость', 'crit_resist' => 'Стойкость к критам',
            'strength' => 'Сила',
            'attack' => 'Атака', 'mp_max' => 'Мана', 'magic_damage_percent' => 'Магический урон',
            'monster_experience_percent' => 'Опыт с монстров', 'drop_chance_percent' => 'Шанс добычи',
            'aggression_reduction_percent' => 'Агрессия монстров',
        ],
        'item_type' => [
            'resource' => 'Ресурс', 'fish' => 'Рыба', 'precious_gem' => 'Драгоценный камень', 'plant' => 'Растение', 'mushroom' => 'Гриб',
            'wood' => 'Дерево', 'tool' => 'Инструмент', 'weapon' => 'Оружие', 'shield' => 'Щит', 'armor' => 'Броня', 'helmet' => 'Шлем',
            'shoulder' => 'Наплечники', 'forearm' => 'Наручи', 'legging' => 'Поножи', 'chain_armor' => 'Кольчуга', 'cloak' => 'Плащ',
            'shoes' => 'Обувь', 'gloves' => 'Перчатки', 'belt' => 'Пояс', 'bag' => 'Сумка', 'ring' => 'Кольцо', 'earring' => 'Серьга',
            'necklace' => 'Ожерелье', 'quiver' => 'Колчан', 'arrow' => 'Стрелы', 'key' => 'Ключ', 'lockpick' => 'Отмычка',
            'trade_goods' => 'Торговый товар', 'potion' => 'Эликсир', 'scroll' => 'Свиток', 'treasure_map' => 'Карта сокровищ',
            'treasure_map_fragment' => 'Фрагмент карты', 'quest' => 'Квестовый предмет', 'artifact' => 'Артефакт', 'souvenir' => 'Сувенир',
            'recipe' => 'Рецепт', 'book' => 'Книга заклинаний', 'boss_manual' => 'Трактат о боссе', 'chest' => 'Сундук',
            'holiday_gift' => 'Праздничный подарок', 'container' => 'Контейнер', 'combo_cube' => 'Комбо-куб', 'eat' => 'Еда',
            'gift' => 'Подарок', 'gem' => 'Камень', 'element_stone' => 'Камень стихии', 'mount' => 'Оправа', 'rune' => 'Руна',
            'rune_key' => 'Рунный ключ', 'misc' => 'Разное',
        ],
        'slot' => [
            'hand' => 'Рука', 'helmet' => 'Шлем', 'shoulder' => 'Плечи', 'forearm' => 'Предплечье', 'armor' => 'Доспех',
            'legging' => 'Поножи', 'chain_armor' => 'Кольчуга', 'cloak' => 'Плащ', 'shoes' => 'Обувь', 'gloves' => 'Перчатки',
            'belt' => 'Пояс', 'bag' => 'Сумка', 'ring' => 'Кольцо', 'earring' => 'Серьга', 'necklace' => 'Ожерелье', 'quiver' => 'Колчан',
        ],
        'rarity' => [
            'common' => 'Обычный', 'uncommon' => 'Необычный', 'rare' => 'Редкий', 'epic' => 'Эпический',
            'legendary' => 'Легендарный', 'heroic' => 'Героический',
        ],
        'element' => [
            'fire' => 'Огонь', 'water' => 'Вода', 'earth' => 'Земля', 'air' => 'Воздух', 'dark' => 'Тьма', 'light' => 'Свет',
        ],
        'monster_type' => [
            'beast' => 'Зверь', 'construct' => 'Конструкт', 'demon' => 'Демон', 'dragon' => 'Дракон', 'elemental' => 'Элементаль',
            'humanoid' => 'Гуманоид', 'insect' => 'Насекомое', 'plant' => 'Растение', 'undead' => 'Нежить',
        ],
        'attack_style' => [
            'bite' => 'Укус', 'claws' => 'Когти', 'crush' => 'Сокрушение', 'fire' => 'Огонь', 'ghost' => 'Призрачный удар',
            'slime' => 'Слизь', 'sting' => 'Жало', 'strike' => 'Удар', 'vines' => 'Лозы', 'weapon' => 'Оружие',
        ],
        'passive' => [
            'reflect' => 'Отражение урона', 'vampirism' => 'Вампиризм', 'armor_pierce' => 'Пробивание брони',
            'chain_attack' => 'Цепная атака', 'counter_attack' => 'Контратака', 'double_strike' => 'Двойной удар', 'rage' => 'Ярость',
            'second_wind' => 'Второе дыхание', 'shield' => 'Щит', 'stun' => 'Оглушение',
        ],
        'requirement' => ['level' => 'Уровень', 'stat' => 'Характеристика', 'skill' => 'Навык'],
        'item_effect' => [
            'change_avatar' => 'Смена образа', 'change_race' => 'Смена расы', 'charge_god_rune' => 'Заряд божественной руны',
            'cure_bleed' => 'Лечит кровотечение', 'cure_burn' => 'Лечит ожог', 'cure_paralysis' => 'Снимает паралич',
            'cure_poison' => 'Лечит отравление', 'expand_warehouse' => 'Расширение склада', 'grant_diamonds' => 'Алмазы',
            'grant_premium' => 'Премиум', 'grant_reputation' => 'Репутация', 'heal_hp' => 'Восстанавливает здоровье',
            'heal_mp' => 'Восстанавливает ману', 'open_god_treasury' => 'Открывает сокровищницу богов', 'produce_item' => 'Создаёт предмет',
            'rename_name' => 'Смена имени', 'respec_stats' => 'Сброс характеристик', 'restore_lost_exp' => 'Возврат потерянного опыта',
            'teleport_location' => 'Телепорт',
        ],
        'effect_type' => ['buff' => 'Бафф', 'debuff' => 'Дебафф', 'neutral' => 'Нейтральный'],
        'effect_active' => [
            'bleed' => 'Кровотечение', 'burn' => 'Ожог', 'exp_boost' => 'Бонус опыта', 'paralysis' => 'Паралич',
            'poison' => 'Отравление', 'regen' => 'Регенерация', 'stun' => 'Оглушение',
        ],
        'quest_type' => [
            'main' => 'Сюжетные', 'one_time' => 'Одноразовые', 'repeatable' => 'Повторяемые', 'reputation' => 'Репутационные', 'clan' => 'Клановые',
        ],
        'quest_type_one' => [
            'main' => 'Сюжетный', 'one_time' => 'Одноразовый', 'repeatable' => 'Повторяемый', 'reputation' => 'Репутационный', 'clan' => 'Клановый',
        ],
        'objective' => [
            'kill' => 'Убить', 'collect' => 'Собрать', 'talk' => 'Поговорить', 'deliver' => 'Доставить', 'use_item' => 'Использовать',
        ],
        'reward' => [
            'item' => 'Предмет', 'money' => 'Монеты', 'exp' => 'Опыт', 'reputation' => 'Репутация', 'location_access' => 'Доступ к локации',
            'clan_points' => 'Очки клана', 'reputation_points' => 'Очки репутации',
        ],
        'dungeon_type' => ['linear' => 'Линейное', 'survival' => 'Выживание', 'boss_rush' => 'Босс-раш', 'tower' => 'Башня'],
        'spell_type' => [
            'attack' => 'Атакующие', 'defense' => 'Защитные', 'buff' => 'Усиления', 'debuff' => 'Ослабления', 'heal' => 'Лечение', 'utility' => 'Утилиты',
        ],
        'target' => ['self' => 'На себя', 'all' => 'По всем', 'enemy' => 'На врага'],
        'mechanic' => [
            'aoe_attack' => 'Удар по площади', 'berserk' => 'Берсерк', 'damage_to_heal' => 'Урон в лечение', 'death_explosion' => 'Взрыв при смерти',
            'dispel_players' => 'Развеивание эффектов', 'enrage' => 'Ярость', 'immunity' => 'Неуязвимость', 'life_drain' => 'Похищение жизни',
            'mass_debuff' => 'Массовое ослабление', 'mirror_image' => 'Зеркальные копии', 'reflect_damage' => 'Отражение урона',
            'regeneration' => 'Регенерация', 'revive' => 'Воскрешение', 'shield' => 'Щит', 'summon_minions' => 'Призыв приспешников',
        ],
        'skill_type' => ['combat' => 'Боевые', 'magic' => 'Магические', 'peaceful' => 'Мирные'],
    ];
}
