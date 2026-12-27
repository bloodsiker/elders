@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">Монстры</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'skull']) Бестиарий
@endsection
@section('title', 'Монстры')
@section('lead', 'Все обитатели мира Тэйл: характеристики по уровням, локации и добыча.')
@section('hero_meta')
    <span class="badge is-gold">{{ $monsters->count() }} обычных</span>
    <span class="badge is-boss">{{ $boss->count() }} боссов</span>
@endsection

@php
    $monsterTile = function ($m) {
        $levels = $m->children->pluck('lvl')->filter();
        return [
            'image' => optional($m->children->first(fn ($c) => !empty($c->image)))->image,
            'range' => $levels->isEmpty() ? null : ($levels->min() === $levels->max() ? 'ур. ' . $levels->min() : 'ур. ' . $levels->min() . '–' . $levels->max()),
            'levels' => $m->children->count(),
        ];
    };
    $groups = $monsters->groupBy(fn ($m) => mb_strtoupper(mb_substr($m->name, 0, 1)));
@endphp

@section('content')
    <div class="stack-lg" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="monster-search" class="visually-hidden">Найти монстра</label>
                <input type="search" id="monster-search" data-filter-input placeholder="Найти монстра… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $monsters->count() + $boss->count() }}</span></span>
        </div>

        <section class="panel is-boss" data-filter-group aria-labelledby="boss-title">
            <div class="panel-head">
                <h2 id="boss-title">@include('partials.icon', ['name' => 'crown']) Боссы</h2>
                <span class="count" data-filter-count>{{ $boss->count() }}</span>
            </div>
            <ul class="tiles">
                @foreach($boss as $bossMonster)
                    @php $t = $monsterTile($bossMonster); @endphp
                    <li data-filter-item data-name="{{ $bossMonster->name }}">
                        <a class="tile" href="{{ route('skazanie.monster', ['id' => $bossMonster->id]) }}">
                            @include('partials.thumb', ['src' => $t['image'], 'alt' => ''])
                            <span class="tile-body">
                                <span class="tile-name">{{ $bossMonster->name }}</span>
                                @if($t['range'])<span class="tile-meta">{{ $t['range'] }}</span>@endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="panel" aria-labelledby="regular-title" data-filter-group>
            <div class="panel-head">
                <h2 id="regular-title">@include('partials.icon', ['name' => 'skull']) Обычные монстры</h2>
                <span class="count" data-filter-count>{{ $monsters->count() }}</span>
            </div>
            <div class="letter-groups">
                @foreach($groups as $letter => $group)
                    <div class="letter-group" data-filter-group>
                        <h3>{{ $letter }}</h3>
                        <ul class="tiles">
                            @foreach($group as $monster)
                                @php $t = $monsterTile($monster); @endphp
                                <li data-filter-item data-name="{{ $monster->name }}">
                                    <a class="tile" href="{{ route('skazanie.monster', ['id' => $monster->id]) }}">
                                        @include('partials.thumb', ['src' => $t['image'], 'alt' => ''])
                                        <span class="tile-body">
                                            <span class="tile-name">{{ $monster->name }}</span>
                                            @if($t['range'])<span class="tile-meta">{{ $t['range'] }}</span>@endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        <p class="filter-empty" data-filter-empty hidden>Ничего не найдено. Попробуйте другое название.</p>
    </div>
@endsection
