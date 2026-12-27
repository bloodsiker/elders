<?php

namespace App\Http\Controllers\Eternum;

use App\Models\Eternum\Effect;
use App\Models\Eternum\MagicSkill;
use App\Models\Eternum\MagicSkillEffect;
use App\Models\Eternum\MonsterEffect;

class MagicController extends EternumController
{
    public function index()
    {
        $seo = $this->seo('Магия и заклинания', 'Заклинания «Вечности»: урон, мана, перезарядка, требования, эффекты и книги для изучения.');

        $spells = MagicSkill::with('skill')->orderBy('level')->orderBy('name')->get();
        $order = ['attack', 'defense', 'heal', 'buff', 'debuff', 'utility'];
        $groups = $spells->groupBy('type')->sortBy(fn ($g, $type) => array_search($type, $order, true));

        return view('eternum.magic', compact('seo', 'spells', 'groups'));
    }

    public function show(int $id)
    {
        $spell = MagicSkill::with(['effects.effect', 'requirements.skill', 'books.item', 'skill', 'upgrades'])->findOrFail($id);
        $seo = $this->seo('Заклинание «' . $spell->name . '»', $spell->description ?: ('Заклинание «' . $spell->name . '» в игре «Вечность»: урон, мана, требования и эффекты.'), $spell->imageUrl(), 'article');

        $upgradedBy = MagicSkill::where('upgrades_skill_id', $id)->orderBy('level')->get();

        return view('eternum.spell', compact('seo', 'spell', 'upgradedBy'));
    }

    public function effects()
    {
        $seo = $this->seo('Эффекты', 'Баффы и дебаффы «Вечности»: длительность, урон за тик, накопление и снятие.');

        $effects = Effect::orderBy('type')->orderBy('name')->get();
        $usedBySpells = MagicSkillEffect::with('effect')->get()->groupBy('effect_id')->map->count();
        $usedByMonsters = MonsterEffect::query()->get()->groupBy('effect_id')->map->count();

        return view('eternum.effects', compact('seo', 'effects', 'usedBySpells', 'usedByMonsters'));
    }
}
