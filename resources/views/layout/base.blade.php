<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#1a2131">
    @php
        $seo ??= app(\App\Services\SeoService::class);
        $game = $currentGame ?? \App\Support\Games::current();
        $ogImage = $seo->getImage() ?? asset($game['hero_image']);
        $ogImage = preg_match('#^https?://#', $ogImage) ? $ogImage : url($ogImage);

        // Breadcrumbs JSON-LD from the same section that is rendered on the page
        $crumbs = [['name' => $game['name'], 'url' => route($game['slug'] . '.home')]];
        if (preg_match_all('#<li[^>]*>\s*(?:<a href="([^"]+)"[^>]*>(.*?)</a>|(.*?))\s*</li>#s', View::yieldContent('breadcrumbs'), $m, PREG_SET_ORDER)) {
            foreach ($m as $li) {
                $name = trim(html_entity_decode(strip_tags($li[2] !== '' ? $li[2] : ($li[3] ?? ''))));
                if ($name !== '') {
                    $crumbs[] = ['name' => $name, 'url' => $li[1] !== '' ? html_entity_decode($li[1]) : $seo->getCanonical()];
                }
            }
        }
        $jsonLd = [[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['url'],
            ])->all(),
        ]];
        if (request()->routeIs('eternum.home')) {
            $jsonLd[] = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => 'Elders — справочник по игре «Вечность»',
                'url' => route('eternum.home'),
                'inLanguage' => 'ru',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('eternum.search') . '?search={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ];
        }
    @endphp
    <title>{{ $seo->getTitle() }}</title>
    <meta name="description" content="{{ $seo->getDescription() }}">
    <meta name="keywords" content="{{ $seo->getKeywords() }}">
    <meta name="robots" content="{{ $seo->getRobots() }}">
    <link rel="canonical" href="{{ $seo->getCanonical() }}">

    <meta property="og:site_name" content="Elders">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:type" content="{{ $seo->getType() }}">
    <meta property="og:title" content="{{ $seo->getTitle() }}">
    <meta property="og:description" content="{{ $seo->getDescription() }}">
    <meta property="og:url" content="{{ $seo->getCanonical() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="{{ $seo->getImage() ? 'summary' : 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo->getTitle() }}">
    <meta name="twitter:description" content="{{ $seo->getDescription() }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @foreach($jsonLd as $ld)
        <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endforeach
    @stack('head')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap&subset=cyrillic" rel="stylesheet">
    <link href="{{ asset('front/css/elders.css') }}?v={{ filemtime(public_path('front/css/elders.css')) }}" rel="stylesheet">
    <link rel="icon" href="{{ asset('front/assets/images/favicon.png') }}" type="image/png">
</head>
<body>
@include('partials.icons')

<a href="#content" class="skip-link">Перейти к содержимому</a>

@include('layout/header')

<header class="hero" style="--hero-image: url('{{ asset($game['hero_image']) }}')">
    <div class="container">
        @hasSection('breadcrumbs')
            <nav class="breadcrumbs" aria-label="Навигационная цепочка">
                <ol>
                    <li><a href="{{ route($game['slug'] . '.home') }}">{{ $game['name'] }}</a></li>
                    @yield('breadcrumbs')
                </ol>
            </nav>
        @endif

        @hasSection('eyebrow')
            <p class="eyebrow">@yield('eyebrow')</p>
        @endif

        <h1 id="content" tabindex="-1">@yield('title', 'Elders')</h1>

        @hasSection('lead')
            <p class="lead">@yield('lead')</p>
        @endif

        @hasSection('hero_meta')
            <div class="hero-meta">@yield('hero_meta')</div>
        @endif
    </div>
</header>

<main class="site-main">
    <div class="container">
        @yield('content')
    </div>
</main>

@include('layout/footer')

<script src="{{ asset('front/js/elders.js') }}?v={{ filemtime(public_path('front/js/elders.js')) }}" defer></script>
@stack('footer_scripts')
</body>
</html>
