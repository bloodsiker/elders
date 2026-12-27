<?php

namespace App\Http\Controllers;


use App\Models\Item;
use App\Models\ItemEquipment;
use App\Models\Location;
use App\Models\Monster;
use App\Models\Nps;
use App\Models\Quest;
use App\Models\QuestCategory;
use App\Services\SeoService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private SeoService $seoService;

    public function __construct(SeoService $seoService) {

        $this->seoService = $seoService;
    }

    private function seo(string $title, string $description, ?string $image = null, string $type = 'website'): SeoService
    {
        return $this->seoService
            ->setTitle($title . ' — ' . config('games.games.skazanie.seo_suffix') . ' | Elders')
            ->setDescription(\Illuminate\Support\Str::limit(strip_tags($description), 200))
            ->setKeywords('Сказание, Тэйл, Skazanie, текстовая браузерная игра, ' . $title)
            ->setImage($image ? asset($image) : null)
            ->setType($type);
    }

    public function main()
    {
        $locations = Location::whereNull('parent_id')->get();

        $seo = $this->seo('Справочник по игре', 'Справочник клана Elders по текстовой браузерной RPG «Сказание» (мир Тэйл): карты, монстры, предметы, артефакты и квесты.');

        return view('skazanie.homepage', compact('locations', 'seo'));
    }

    public function maps()
    {
        $locations = Location::whereNull('parent_id')->with('children.children.children.children')->get();

        $seo = $this->seo('Карты мира Тэйл', 'Карты областей и подземелий мира Тэйл в игре «Сказание»: все локации со ссылками на карты.');

        return view('skazanie.maps', compact('locations', 'seo'));
    }

    public function location($id)
    {
        $location = Location::with(['parent', 'children', 'items', 'nps', 'monsters.parent'])->findOrFail($id);

        $seo = $this->seo(
            'Локация ' . $location->name,
            'Локация «' . $location->name . '» в игре «Сказание»: монстры (' . $location->monsters->count() . '), предметы (' . $location->items->count() . ') и НПС (' . $location->nps->count() . ').'
        );

        return view('skazanie.location', compact('location', 'seo'));
    }

    public function monsters()
    {
        $monsters = Monster::whereNull('parent_id')->where('is_boss', false)->with('children')->orderBy('name')->get();
        $boss = Monster::whereNull('parent_id')->where('is_boss', true)->with('children')->orderBy('name')->get();

        $seo = $this->seo('Монстры и боссы', 'Все монстры и боссы мира Тэйл в игре «Сказание»: характеристики по уровням, локации и добыча.');

        return view('skazanie.monsters', compact('monsters', 'boss', 'seo'));
    }

    public function monster($id)
    {
        $monster = Monster::with(['children.locations', 'items'])->findOrFail($id);

        $levels = $monster->children->pluck('lvl')->filter();
        $seo = $this->seo(
            ($monster->is_boss ? 'Босс ' : 'Монстр ') . $monster->name,
            ($monster->is_boss ? 'Босс ' : 'Монстр ') . '«' . $monster->name . '» в игре «Сказание»'
                . ($levels->isNotEmpty() ? ', уровни ' . $levels->min() . '–' . $levels->max() : '')
                . ': характеристики, места обитания и добыча.',
            optional($monster->children->first(fn ($c) => !empty($c->image)))->image,
            'article'
        );

        return view('skazanie.monster', compact('monster', 'seo'));
    }

    public function monsterDetails($id, $child_id)
    {
        $parentMonster = Monster::with(['children', 'items'])->findOrFail($id);
        $monster = Monster::with(['locations', 'parent.items'])->findOrFail($child_id);
        // the level must belong to this monster, otherwise the URL is a duplicate of another page
        abort_unless((int) $monster->parent_id === (int) $parentMonster->id, 404);

        $seo = $this->seo(
            $monster->name . ' ' . $monster->lvl . ' уровня',
            '«' . $monster->name . '» ' . $monster->lvl . ' уровня в игре «Сказание»: здоровье ' . $monster->hp . ', атака ' . $monster->attack . ', броня ' . $monster->armor . ', локации и добыча.',
            $monster->image,
            'article'
        );

        return view('skazanie.monster_details', compact('monster', 'parentMonster', 'seo'));
    }

    public function items()
    {
        $items = Item::query()->orderBy('name')->get();

        $seo = $this->seo('Предметы', 'Ресурсы, оружие, ключи и квестовые предметы игры «Сказание»: где найти и с кого выпадают.');

        return view('skazanie.items', compact('items', 'seo'));
    }

    public function itemDetails($id)
    {
        $item = Item::findOrFail($id);
        $revelationItems = [];
        if ($item->itemEquipment) {
            $revelationItems = ItemEquipment::where('skill_id', $item->itemEquipment->skill_id)->get();
        }

        $seo = $this->seo(
            ($item->itemArtifact ? 'Артефакт ' : '') . $item->name,
            trim(($item->description && mb_strlen($item->description) > 60 ? $item->description . ' ' : '')
                . '«' . $item->name . '» в игре «Сказание»: где встречается, с каких монстров выпадает и характеристики.'),
            $item->image,
            'article'
        );

        return view('skazanie.item_details', compact('item', 'revelationItems', 'seo'));
    }

    public function nps()
    {
        $nps = Nps::query()->with('locations')->orderBy('name')->get();

        $seo = $this->seo('НПС', 'Неигровые персонажи мира Тэйл в игре «Сказание» и локации, где их можно встретить.');

        return view('skazanie.nps', compact('nps', 'seo'));
    }

    public function artifacts()
    {
        $artifacts = Item::with('itemArtifact')
            ->where('type', Item::TYPE_ARTIFACT)
            ->get()
            ->sortBy(function ($item) {
                return optional($item->itemArtifact)->lvl;
            });

        $seo = $this->seo('Артефакты', 'Игровые и премиум артефакты «Сказания»: бонусы к характеристикам и минимальный уровень.');

        return view('skazanie.artifacts', compact('artifacts', 'seo'));
    }

    public function categoryQuests(string $slug)
    {
        $categories = QuestCategory::withCount('quests')->get();
        $selectCategory = QuestCategory::where('slug', $slug)->firstOrFail();
        $seo = $this->seo($selectCategory->name, $selectCategory->name . ' в игре «Сказание»: у кого взять задание, где искать НПС и какая награда.');
        $quests = Quest::query()->with('npc.locations')->where('quest_category_id', $selectCategory->id)->orderByDesc('sort_order')->get();

        return view('skazanie.quests', compact('categories', 'quests', 'selectCategory', 'seo'));
    }

    public function quests()
    {
        $seo = $this->seo('Квесты', 'Квесты мира Тэйл в игре «Сказание»: НПС, локации и награды.');

        $categories = QuestCategory::withCount('quests')->get();
        $quests = Quest::query()->with('npc.locations')->orderByDesc('sort_order')->get();

        return view('skazanie.quests', compact('categories', 'quests', 'seo'));
    }

    public function quest(int $id)
    {
        $categories = QuestCategory::withCount('quests')->get();
        $quest = Quest::findOrFail($id);
        $seo = $this->seo('Квест «' . \Illuminate\Support\Str::limit($quest->title, 70) . '»', $quest->description ?: ('Квест «' . $quest->title . '» в игре «Сказание».'), null, 'article');

        return view('skazanie.quest', compact('categories', 'quest', 'seo'));
    }

    public function search(Request $request)
    {
        $categories = QuestCategory::withCount('quests')->get();

        $search = $request->get('search');
        $seo = $this->seo('Поиск «' . \Illuminate\Support\Str::limit((string) $search, 50) . '»', 'Поиск по квестам игры «Сказание».')->noIndex();

//        $quests = Quest::query()
//            ->select('*')
//            ->selectRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE) AS relevance", [$search])
//            ->whereRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE)", [$search])
//            ->orderByDesc('relevance')
//            ->orderByDesc('sort_order')
//            ->get();

        $quests = Quest::query()
            ->with('npc.locations')
            ->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            })
            ->orderByDesc('sort_order')
            ->get();

        return view('skazanie.quests', compact('categories', 'quests', 'seo'));
    }
}
