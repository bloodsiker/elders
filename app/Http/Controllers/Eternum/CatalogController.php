<?php

namespace App\Http\Controllers\Eternum;

use App\Models\Eternum\Item;
use App\Models\Eternum\Monster;
use App\Models\Eternum\QuestObjective;
use App\Support\Eternum;
use Illuminate\Http\Request;

class CatalogController extends EternumController
{
    public function monsters()
    {
        $seo = $this->seo('Монстры и боссы', 'Все монстры и боссы «Вечности»: уровни, здоровье, урон, стихии, добыча и места обитания.');

        $monsters = Monster::orderBy('lvl')->orderBy('name')->get();
        $bosses = $monsters->where('is_boss', true)->values();
        $regular = $monsters->where('is_boss', false)->values();

        // level brackets of 10: 1–9, 10–19, ...
        $brackets = $regular->groupBy(fn ($m) => intdiv((int) $m->lvl, 10))
            ->sortKeys()
            ->mapWithKeys(function ($group, $bucket) {
                $from = max(1, $bucket * 10);
                $to = $bucket * 10 + 9;

                return ["{$from}–{$to}" => $group];
            });

        return view('eternum.monsters', compact('seo', 'bosses', 'regular', 'brackets'));
    }

    public function monster(int $id)
    {
        $monster = Monster::with([
            'drops.item',
            'locations.map',
            'effects.effect',
            'phases',
            'mechanics.ability',
        ])->findOrFail($id);

        $seo = $this->seo(
            ($monster->is_boss ? 'Босс ' : 'Монстр ') . $monster->name . ' (ур. ' . $monster->lvl . ')',
            $monster->description ?: (($monster->is_boss ? 'Босс ' : 'Монстр ') . $monster->name . ' ' . $monster->lvl . ' уровня в игре «Вечность»: характеристики, добыча и места обитания.'),
            $monster->imageUrl(),
            'article'
        );

        $drops = $monster->drops->filter(fn ($d) => $d->item !== null)->sortBy(fn ($d) => $d->item->name)->values();
        $locationsByMap = $monster->locations->unique('id')->sortBy('id')->groupBy(fn ($l) => $l->map?->name ?? 'Без карты');

        $quests = QuestObjective::with('quest')
            ->where('target_type', 'monster')
            ->where(fn ($q) => $q->where('target_id', $id)->orWhereJsonContains('target_ids', $id))
            ->get()->pluck('quest')->filter()->unique('id');

        return view('eternum.monster', compact('seo', 'monster', 'drops', 'locationsByMap', 'quests'));
    }

    private const ITEMS_PER_PAGE = 60;

    /**
     * Items catalogue with server-side filters and pagination.
     * A request with ?fragment=1 (infinite scroll / live filters) gets JSON: {html, next, total}.
     */
    public function items(Request $request)
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'group' => array_key_exists($request->query('group'), Eternum::ITEM_GROUPS) ? $request->query('group') : 'all',
            'rarity' => array_key_exists($request->query('rarity'), Eternum::LABELS['rarity']) ? $request->query('rarity') : 'all',
        ];

        $query = Item::query()->select(['id', 'name', 'type', 'rarity', 'image'])->orderBy('name')->orderBy('id');
        if ($filters['q'] !== '') {
            $query->where('name', 'like', '%' . addcslashes($filters['q'], '%_\\') . '%');
        }
        if ($filters['group'] !== 'all') {
            $types = Eternum::ITEM_GROUPS[$filters['group']]['types'];
            // "other" also collects types that are not mapped to any group
            $filters['group'] === 'other'
                ? $query->whereNotIn('type', collect(Eternum::ITEM_GROUPS)->except('other')->pluck('types')->flatten())
                : $query->whereIn('type', $types);
        }
        if ($filters['rarity'] !== 'all') {
            $query->where('rarity', $filters['rarity']);
        }

        // pagination links keep the active filters, but never the internal "fragment" flag
        $activeFilters = array_filter($filters, fn ($v) => $v !== '' && $v !== 'all');
        $items = $query->paginate(self::ITEMS_PER_PAGE)->setPath(route('eternum.items'));
        $nextUrl = $items->hasMorePages()
            ? route('eternum.items', $activeFilters + ['page' => $items->currentPage() + 1])
            : null;

        if ($request->boolean('fragment')) {
            return response()->json([
                'html' => view('eternum.partials.item-list', ['items' => $items])->render(),
                'next' => $nextUrl,
                'total' => $items->total(),
            ]);
        }

        $seo = $this->seo(
            'Предметы' . ($items->currentPage() > 1 ? ' — страница ' . $items->currentPage() : ''),
            'Оружие, броня, украшения, ресурсы и расходники «Вечности»: характеристики, требования и где добыть.'
        );
        // paginated pages are canonical to themselves; filtered/search views stay out of the index
        $seo->setCanonical($items->currentPage() > 1 ? route('eternum.items', ['page' => $items->currentPage()]) : route('eternum.items'));
        if ($activeFilters !== []) {
            $seo->noIndex();
        }

        $typeCounts = Item::query()->selectRaw('type, count(*) as c')->groupBy('type')->pluck('c', 'type');
        $groupCounts = $typeCounts->groupBy(fn ($c, $type) => Eternum::itemGroup($type), true)->map->sum();
        $rarityCounts = Item::query()->selectRaw('rarity, count(*) as c')->groupBy('rarity')->pluck('c', 'rarity');
        $totalItems = $typeCounts->sum();

        return view('eternum.items', compact('seo', 'items', 'nextUrl', 'filters', 'groupCounts', 'rarityCounts', 'totalItems'));
    }

    public function item(int $id)
    {
        $item = Item::with([
            'stats',
            'requirements.skill',
            'effects.target',
            'contents.item',
            'containedIn.parent',
            'drops.monster',
            'spellBooks.spell',
            'questRewards.quest',
            'skill',
            'upgradeTo',
        ])->findOrFail($id);

        $seo = $this->seo(
            $item->name . ' — ' . mb_strtolower(Eternum::label('item_type', $item->type)),
            $item->description ?: (Eternum::label('item_type', $item->type) . ' «' . $item->name . '» в игре «Вечность»: характеристики, требования и где добыть.'),
            $item->imageUrl(),
            'article'
        );

        $upgradedFrom = Item::where('upgrade_to_share_item_id', $id)->get();
        $questObjectives = QuestObjective::with('quest')->where('share_item_id', $id)->get()
            ->pluck('quest')->filter()->unique('id');

        return view('eternum.item', compact('seo', 'item', 'upgradedFrom', 'questObjectives'));
    }
}
