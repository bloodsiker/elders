<?php

namespace App\Http\Controllers\Eternum;

use App\Models\Eternum\Item;
use App\Models\Eternum\Location;
use App\Models\Eternum\LocationMonster;
use App\Models\Eternum\MagicSkill;
use App\Models\Eternum\Map;
use App\Models\Eternum\Monster;
use App\Models\Eternum\Npc;
use App\Models\Eternum\Quest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class WorldController extends EternumController
{
    public function maps()
    {
        $seo = $this->seo('Карты мира', 'Карты и области мира «Вечности»: локации, монстры и НПС каждой карты.');

        $maps = Map::where('is_listed', true)->withCount('locations')->orderBy('id')->get();
        $roots = $maps->whereNull('parent_id')->values();
        $childrenByParent = $maps->whereNotNull('parent_id')->groupBy('parent_id');

        return view('eternum.maps', compact('seo', 'maps', 'roots', 'childrenByParent'));
    }

    public function map(int $id)
    {
        $map = Map::with(['parent', 'children' => fn ($q) => $q->where('is_listed', true)->withCount('locations')->orderBy('id')])->findOrFail($id);
        $seo = $this->seo('Карта ' . $map->name, 'Карта «' . $map->name . '» в игре «Вечность»: локации, монстры и НПС.', $map->imageUrl());

        $locations = Location::where('map_id', $id)->orderBy('id')->get();
        $spawns = LocationMonster::whereIn('location_id', $locations->pluck('id'))->get(['location_id', 'monster_id']);
        $monsterCounts = $spawns->groupBy('location_id')->map(fn ($g) => $g->pluck('monster_id')->unique()->count());
        $monsters = Monster::whereIn('id', $spawns->pluck('monster_id')->unique())->orderBy('lvl')->orderBy('name')->get();
        $npcs = Npc::whereIn('location_id', $locations->pluck('id'))->where('hide_location', false)->orderBy('name')->get();

        return view('eternum.map', compact('seo', 'map', 'locations', 'monsterCounts', 'monsters', 'npcs'));
    }

    public function location(int $id)
    {
        $location = Location::with(['map', 'dungeon', 'monsters', 'npcs' => fn ($q) => $q->where('hide_location', false)])->findOrFail($id);
        $seo = $this->seo(
            $location->name . ' ' . $location->number() . ($location->map ? ' — ' . $location->map->name : ''),
            $location->description ?: ('Локация ' . $location->name . ' (' . $location->number() . ') в игре «Вечность»: монстры, НПС и переходы.'),
            $location->imageUrl() ?: $location->map?->imageUrl()
        );

        $monsters = $location->monsters->unique('id')->sortBy([['lvl', 'asc'], ['name', 'asc']])->values();
        $exits = $location->exits();

        return view('eternum.location', compact('seo', 'location', 'monsters', 'exits'));
    }

    public function npcs()
    {
        $seo = $this->seo('НПС', 'Неигровые персонажи «Вечности»: где найти и какие задания они дают.');

        $npcs = Npc::with('location.map')->withCount('startQuests')->orderBy('name')->get();

        return view('eternum.npcs', compact('seo', 'npcs'));
    }

    public function npc(int $id)
    {
        $npc = Npc::with(['location.map', 'startQuests', 'completeQuests'])->findOrFail($id);
        $seo = $this->seo('НПС ' . $npc->name, $npc->description ?: ('НПС ' . $npc->name . ' в игре «Вечность»: где найти и какие квесты выдаёт.'), $npc->imageUrl(), 'article');

        return view('eternum.npc', compact('seo', 'npc'));
    }

    public function quests()
    {
        $seo = $this->seo('Квесты', 'Все квесты «Вечности»: сюжетные, повторяемые, репутационные и клановые задания, НПС и награды.');

        $quests = Quest::with(['startNpc', 'rewards.item'])->orderBy('id')->get();
        $order = ['main', 'one_time', 'repeatable', 'reputation', 'clan'];
        $groups = $quests->groupBy('type')->sortBy(fn ($g, $type) => array_search($type, $order, true));

        return view('eternum.quests', compact('seo', 'quests', 'groups'));
    }

    public function quest(int $id)
    {
        $quest = Quest::with([
            'startNpc.location', 'completeNpc.location', 'stages.completeNpc', 'stages.grantItem',
            'objectives.item', 'objectives.map', 'rewards.item', 'rewards.location', 'parent', 'after',
        ])->findOrFail($id);
        $seo = $this->seo('Квест «' . $quest->title . '»', $quest->description ?: ('Квест «' . $quest->title . '» в игре «Вечность»: цели, этапы и награда.'), null, 'article');

        $targets = $this->resolveObjectiveTargets($quest->objectives);
        $next = Quest::where('after_quest_id', $id)->orWhere('parent_quest_id', $id)->get();

        return view('eternum.quest', compact('seo', 'quest', 'targets', 'next'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->get('search', ''));
        $seo = $this->seo($q !== '' ? 'Поиск «' . $q . '»' : 'Поиск')->noIndex();

        $results = [];
        if (mb_strlen($q) >= 2) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $results = [
                'monsters' => Monster::where('name', 'like', $like)->orderBy('lvl')->limit(30)->get(),
                'items' => Item::where('name', 'like', $like)->orderBy('name')->limit(60)->get(),
                'locations' => Location::with('map')
                    ->where(fn ($w) => $w->where('name', 'like', $like)->when(ctype_digit(ltrim($q, '№ ')), fn ($w) => $w->orWhere('id', (int) ltrim($q, '№ '))))
                    ->orderBy('id')->limit(30)->get(),
                'npcs' => Npc::where('name', 'like', $like)->orderBy('name')->limit(20)->get(),
                'quests' => Quest::where('title', 'like', $like)->orderBy('title')->limit(30)->get(),
                'spells' => MagicSkill::where('name', 'like', $like)->orderBy('level')->limit(20)->get(),
            ];
        }

        return view('eternum.search', compact('seo', 'q', 'results'));
    }

    /** @return array<int, Collection> objective id => resolved target models */
    private function resolveObjectiveTargets(Collection $objectives): array
    {
        $ids = ['monster' => [], 'item' => [], 'npc' => [], 'location' => []];
        foreach ($objectives as $o) {
            $list = array_filter(array_merge([$o->target_id], (array) ($o->target_ids ?? [])));
            if (isset($ids[$o->target_type])) {
                $ids[$o->target_type] = array_merge($ids[$o->target_type], $list);
            }
        }
        $models = [
            'monster' => Monster::whereIn('id', $ids['monster'])->get()->keyBy('id'),
            'item' => Item::whereIn('id', $ids['item'])->get()->keyBy('id'),
            'npc' => Npc::whereIn('id', $ids['npc'])->get()->keyBy('id'),
            'location' => Location::whereIn('id', $ids['location'])->get()->keyBy('id'),
        ];

        $targets = [];
        foreach ($objectives as $o) {
            $list = array_unique(array_filter(array_merge([$o->target_id], (array) ($o->target_ids ?? []))));
            $targets[$o->id] = collect($list)->map(fn ($tid) => $models[$o->target_type][$tid] ?? null)->filter()->values();
        }

        return $targets;
    }
}
