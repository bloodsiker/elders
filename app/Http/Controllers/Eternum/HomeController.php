<?php

namespace App\Http\Controllers\Eternum;

use App\Models\Eternum\Dungeon;
use App\Models\Eternum\Item;
use App\Models\Eternum\Location;
use App\Models\Eternum\MagicSkill;
use App\Models\Eternum\Monster;
use App\Models\Eternum\Npc;
use App\Models\Eternum\Quest;

class HomeController extends EternumController
{
    public function index()
    {
        $seo = $this->seo('Справочник', 'Справочник по браузерной MMORPG «Вечность» (Eternum): монстры и боссы, предметы, карты мира, НПС, квесты, подземелья и магия.');

        // before the first `eternum:import` the tables do not exist yet (fresh deploy): keep "/" alive
        if (! \App\Http\Middleware\EnsureEternumData::ready()) {
            return view('eternum.empty', compact('seo'));
        }

        $counts = [
            'monsters' => Monster::count(),
            'items' => Item::count(),
            'locations' => Location::count(),
            'npcs' => Npc::count(),
            'quests' => Quest::count(),
            'dungeons' => Dungeon::count(),
            'spells' => MagicSkill::count(),
        ];

        $bosses = Monster::where('is_boss', true)->orderBy('lvl')->get();
        $legendary = Item::whereIn('rarity', ['legendary', 'heroic'])
            ->whereNotIn('type', ['scroll', 'potion', 'misc', 'gift', 'holiday_gift'])
            ->inRandomOrder()->limit(8)->get();
        $dungeons = Dungeon::orderBy('min_level')->get();

        return view('eternum.home', compact('seo', 'counts', 'bosses', 'legendary', 'dungeons'));
    }
}
