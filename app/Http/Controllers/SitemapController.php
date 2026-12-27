<?php

namespace App\Http\Controllers;

use App\Models\Eternum\Dungeon as EternumDungeon;
use App\Models\Eternum\Item as EternumItem;
use App\Models\Eternum\Location as EternumLocation;
use App\Models\Eternum\MagicSkill as EternumSpell;
use App\Models\Eternum\Map as EternumMap;
use App\Models\Eternum\Monster as EternumMonster;
use App\Models\Eternum\Npc as EternumNpc;
use App\Models\Eternum\Quest as EternumQuest;
use App\Models\Item;
use App\Models\Location;
use App\Models\Monster;
use App\Models\Quest;
use App\Models\QuestCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * /sitemap.xml (index) → /sitemaps/{section}.xml, plus a dynamic /robots.txt.
 */
class SitemapController extends Controller
{
    private const TTL = 6 * 3600;

    /** @return array<string, callable(): iterable<string>> section => url generator */
    private function sections(): array
    {
        $eternumReady = Schema::hasTable('eternum_monsters');

        $sections = [
            'skazanie-pages' => fn () => array_map('route', [
                'skazanie.home', 'skazanie.maps', 'skazanie.monsters', 'skazanie.nps', 'skazanie.items', 'skazanie.artifacts', 'skazanie.quests',
            ]),
            'skazanie-monsters' => function () {
                foreach (Monster::whereNull('parent_id')->with('children:id,parent_id')->get(['id']) as $m) {
                    yield route('skazanie.monster', ['id' => $m->id]);
                    foreach ($m->children as $child) {
                        yield route('skazanie.monster.details', ['id' => $m->id, 'child_id' => $child->id]);
                    }
                }
            },
            'skazanie-items' => fn () => Item::pluck('id')->map(fn ($id) => route('skazanie.item.details', ['id' => $id])),
            'skazanie-locations' => fn () => Location::pluck('id')->map(fn ($id) => route('skazanie.location', ['id' => $id])),
            'skazanie-quests' => fn () => QuestCategory::pluck('slug')->map(fn ($slug) => route('skazanie.quest.category', ['slug' => $slug]))
                ->merge(Quest::pluck('id')->map(fn ($id) => route('skazanie.quest', ['id' => $id]))),
        ];

        if ($eternumReady) {
            $sections = [
                'eternum-pages' => fn () => array_map('route', [
                    'eternum.home', 'eternum.monsters', 'eternum.items', 'eternum.maps', 'eternum.npcs',
                    'eternum.quests', 'eternum.dungeons', 'eternum.magic', 'eternum.effects',
                ]),
                'eternum-monsters' => fn () => EternumMonster::pluck('id')->map(fn ($id) => route('eternum.monster', ['id' => $id])),
                'eternum-items' => fn () => EternumItem::pluck('id')->map(fn ($id) => route('eternum.item', ['id' => $id])),
                'eternum-maps' => fn () => EternumMap::where('is_listed', true)->pluck('id')->map(fn ($id) => route('eternum.map', ['id' => $id])),
                'eternum-locations' => fn () => EternumLocation::pluck('id')->map(fn ($id) => route('eternum.location', ['id' => $id])),
                'eternum-npcs' => fn () => EternumNpc::pluck('id')->map(fn ($id) => route('eternum.npc', ['id' => $id])),
                'eternum-quests' => fn () => EternumQuest::pluck('id')->map(fn ($id) => route('eternum.quest', ['id' => $id])),
                'eternum-dungeons' => fn () => EternumDungeon::pluck('id')->map(fn ($id) => route('eternum.dungeon', ['id' => $id])),
                'eternum-spells' => fn () => EternumSpell::pluck('id')->map(fn ($id) => route('eternum.spell', ['id' => $id])),
            ] + $sections;
        }

        return $sections;
    }

    public function index()
    {
        $xml = Cache::remember('sitemap:index', self::TTL, function () {
            $lastmod = $this->eternumImportedAt()?->toAtomString();
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach (array_keys($this->sections()) as $section) {
                $out .= '  <sitemap><loc>' . e(route('sitemap.section', ['section' => $section])) . '</loc>'
                    . ($lastmod && str_starts_with($section, 'eternum-') ? '<lastmod>' . $lastmod . '</lastmod>' : '')
                    . "</sitemap>\n";
            }

            return $out . '</sitemapindex>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function section(string $section)
    {
        $sections = $this->sections();
        abort_unless(isset($sections[$section]), 404);

        $xml = Cache::remember('sitemap:' . $section, self::TTL, function () use ($sections, $section) {
            $lastmod = str_starts_with($section, 'eternum-') ? $this->eternumImportedAt()?->toAtomString() : null;
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($sections[$section]() as $url) {
                $out .= '  <url><loc>' . e($url) . '</loc>' . ($lastmod ? '<lastmod>' . $lastmod . '</lastmod>' : '') . "</url>\n";
            }

            return $out . '</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /logout',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            '',
            'Sitemap: ' . route('sitemap.index'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function eternumImportedAt(): ?Carbon
    {
        if (! Storage::exists('eternum/import.json')) {
            return null;
        }
        $meta = json_decode(Storage::get('eternum/import.json'), true);

        return isset($meta['imported_at']) ? Carbon::parse($meta['imported_at']) : null;
    }
}
