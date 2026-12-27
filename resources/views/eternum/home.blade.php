@extends('layout/base')

@section('eyebrow')
    @include('partials.icon', ['name' => 'emblem']) Справочник клана Elders
@endsection
@section('title', 'Вечность — справочник по игре')
@section('lead', 'Монстры и боссы, предметы, карты мира, квесты, подземелья и магия браузерной MMORPG «Вечность». Данные берутся прямо из игры.')
@section('hero_meta')
    <a class="btn primary" href="{{ config('games.games.eternum.site_url') }}" target="_blank" rel="noopener">
        @include('partials.icon', ['name' => 'sword']) Играть в «Вечность»
    </a>
    <a class="btn" href="{{ route('eternum.monsters') }}">
        @include('partials.icon', ['name' => 'skull']) Бестиарий
    </a>
@endsection

@php
    $sections = [
        ['route' => 'eternum.monsters', 'icon' => 'skull', 'label' => 'Монстры', 'count' => $counts['monsters']],
        ['route' => 'eternum.items', 'icon' => 'package', 'label' => 'Предметы', 'count' => $counts['items']],
        ['route' => 'eternum.maps', 'icon' => 'map', 'label' => 'Локации', 'count' => $counts['locations']],
        ['route' => 'eternum.npcs', 'icon' => 'users', 'label' => 'НПС', 'count' => $counts['npcs']],
        ['route' => 'eternum.quests', 'icon' => 'scroll', 'label' => 'Квесты', 'count' => $counts['quests']],
        ['route' => 'eternum.dungeons', 'icon' => 'castle', 'label' => 'Подземелья', 'count' => $counts['dungeons']],
        ['route' => 'eternum.magic', 'icon' => 'sparkle', 'label' => 'Заклинания', 'count' => $counts['spells']],
    ];
@endphp

@section('content')
    <div class="stack-lg">
        <nav aria-label="Разделы справочника">
            <ul class="counters">
                @foreach($sections as $s)
                    <li>
                        <a class="counter" href="{{ route($s['route']) }}">
                            <b>{{ number_format($s['count'], 0, ',', ' ') }}</b>
                            <span>@include('partials.icon', ['name' => $s['icon']]) {{ $s['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @if($bosses->isNotEmpty())
            <section class="panel is-boss" aria-labelledby="bosses-title">
                <div class="panel-head">
                    <h2 id="bosses-title">@include('partials.icon', ['name' => 'crown']) Боссы</h2>
                    <a class="btn sm" href="{{ route('eternum.monsters') }}#bosses-title">Все монстры @include('partials.icon', ['name' => 'arrow'])</a>
                </div>
                <ul class="tiles">
                    @foreach($bosses as $boss)
                        <li>@include('eternum.partials.monster-tile', ['monster' => $boss, 'bossMark' => false])</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <div class="split">
            @if($dungeons->isNotEmpty())
                <section class="panel" aria-labelledby="dungeons-title">
                    <div class="panel-head">
                        <h2 id="dungeons-title">@include('partials.icon', ['name' => 'castle']) Подземелья</h2>
                    </div>
                    <ul class="link-list">
                        @foreach($dungeons as $dungeon)
                            <li>
                                <a href="{{ route('eternum.dungeon', ['id' => $dungeon->id]) }}">{{ $dungeon->name }}</a>
                                <span class="muted">{{ \App\Support\Eternum::label('dungeon_type', $dungeon->type) }}@if($dungeon->min_level) · с {{ $dungeon->min_level }} ур.@endif</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($legendary->isNotEmpty())
                <section class="panel" aria-labelledby="legend-title">
                    <div class="panel-head">
                        <h2 id="legend-title">@include('partials.icon', ['name' => 'gem']) Легендарные находки</h2>
                    </div>
                    <ul class="tiles">
                        @foreach($legendary as $item)
                            <li>@include('eternum.partials.item-tile', ['item' => $item])</li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside class="cta" aria-labelledby="cta-title">
            <div>
                <h2 id="cta-title">Готовы к приключениям?</h2>
                <p>«Вечность» — браузерная фэнтези MMORPG: бои с монстрами и боссами, подземелья, кланы, крафт и магия.</p>
            </div>
            <a class="btn primary" href="{{ config('games.games.eternum.site_url') }}" target="_blank" rel="noopener">
                Начать играть @include('partials.icon', ['name' => 'arrow'])
            </a>
        </aside>
    </div>
@endsection
