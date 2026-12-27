<?php

namespace App\Http\Controllers\Eternum;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Support\Str;

abstract class EternumController extends Controller
{
    public function __construct(protected SeoService $seoService)
    {
    }

    protected function seo(string $title, ?string $description = null, ?string $image = null, string $type = 'website'): SeoService
    {
        $suffix = config('games.games.eternum.seo_suffix');
        $this->seoService
            ->setTitle($title . ' — ' . $suffix . ' | Elders')
            ->setKeywords('Вечность, Eternum, браузерная игра, MMORPG, ' . $title)
            ->setDescription(Str::limit(trim(strip_tags((string) $description)) !== '' ? strip_tags($description) : ($title . '. Справочник по браузерной MMORPG «Вечность» (Eternum): монстры, предметы, карты, квесты, подземелья и магия.'), 200))
            ->setImage($image)
            ->setType($type);

        return $this->seoService;
    }
}
