@php
    $game = $currentGame ?? \App\Support\Games::current();
    $currentRoute = request()->route()?->getName();
    $searchRoute = $game['slug'] . '.search';
    $hasSearch = \Illuminate\Support\Facades\Route::has($searchRoute);
@endphp
<header class="site-header">
    <div class="container header-top">
        <a href="{{ route($game['slug'] . '.home') }}" class="brand" aria-label="Elders — {{ $game['name'] }}, на главную">
            @include('partials.icon', ['name' => 'emblem'])
            <span>Elders</span>
        </a>

        <nav class="game-switch" aria-label="Выбор игры">
            @foreach(\App\Support\Games::all() as $g)
                <a href="{{ route($g['slug'] . '.home') }}" @if($g['slug'] === $game['slug']) aria-current="true" @endif>{{ $g['name'] }}</a>
            @endforeach
        </nav>

        @if($hasSearch)
            <form action="{{ route($searchRoute) }}" method="get" class="header-search" role="search">
                <label for="site-search" class="visually-hidden">Поиск: {{ $game['name'] }}</label>
                @include('partials.icon', ['name' => 'search'])
                <input type="search" id="site-search" name="search" maxlength="200"
                       placeholder="{{ $game['slug'] === 'eternum' ? 'Поиск по «Вечности»…' : 'Поиск по квестам…' }}"
                       value="{{ $currentRoute === $searchRoute ? request('search') : '' }}">
            </form>
        @endif

        <button type="button" class="nav-toggle" popovertarget="site-nav" aria-label="Открыть меню разделов">
            @include('partials.icon', ['name' => 'menu'])
        </button>
    </div>

    <div class="header-nav">
        <div class="container">
            <nav id="site-nav" class="site-nav" popover aria-label="Разделы: {{ $game['name'] }}">
                <ul>
                    @foreach($game['sections'] as $nav)
                        <li>
                            <a href="{{ route($nav['route']) }}" @if(in_array($currentRoute, $nav['match'], true)) aria-current="page" @endif>
                                @include('partials.icon', ['name' => $nav['icon']])
                                {{ $nav['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </div>
</header>
