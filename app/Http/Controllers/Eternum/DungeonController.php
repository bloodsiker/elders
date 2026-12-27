<?php

namespace App\Http\Controllers\Eternum;

use App\Models\Eternum\Dungeon;

class DungeonController extends EternumController
{
    public function index()
    {
        $seo = $this->seo('Подземелья', 'Подземелья «Вечности»: этапы, монстры, требования к уровню и награды.');

        $dungeons = Dungeon::with(['entryItem', 'map'])->withCount('stages')->orderBy('min_level')->orderBy('tier')->get();

        return view('eternum.dungeons', compact('seo', 'dungeons'));
    }

    public function show(int $id)
    {
        $dungeon = Dungeon::with([
            'stages.monsters.monster', 'stages.monsters.location', 'checkpointRewards.item', 'entryItem', 'map',
        ])->findOrFail($id);
        $seo = $this->seo('Подземелье «' . $dungeon->name . '»', $dungeon->description ?: ('Подземелье «' . $dungeon->name . '» в игре «Вечность»: этапы, монстры и награды.'), null, 'article');

        return view('eternum.dungeon', compact('seo', 'dungeon'));
    }
}
