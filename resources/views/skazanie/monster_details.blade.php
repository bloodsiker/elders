@extends('layout/base')

@php
    $drop = $monster->parent?->items ?? collect();
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('skazanie.monsters') }}">Монстры</a></li>
    <li><a href="{{ route('skazanie.monster', ['id' => $parentMonster->id]) }}">{{ $parentMonster->name }}</a></li>
    <li aria-current="page">Уровень {{ $monster->lvl }}</li>
@endsection
@section('eyebrow')
    @if($parentMonster->is_boss)
        @include('partials.icon', ['name' => 'crown']) Босс
    @else
        @include('partials.icon', ['name' => 'skull']) Монстр
    @endif
@endsection
@section('title')
    {{ $monster->name }}@if($monster->lvl) <span class="muted">· ур. {{ $monster->lvl }}</span>@endif
@endsection

@section('content')
    <div class="stack-lg">
        <div class="split-wide">
            <figure class="portrait">
                @if($monster->image)
                    <img src="{{ asset($monster->image) }}" alt="{{ $monster->name }}">
                @else
                    @include('partials.icon', ['name' => 'skull'])
                @endif
            </figure>

            <div class="stack">
                <section class="panel" aria-labelledby="stats-title">
                    <div class="panel-head">
                        <h2 id="stats-title">@include('partials.icon', ['name' => 'shield']) Характеристики</h2>
                    </div>
                    <dl class="stats">
                        <div><dt>Уровень</dt><dd>{{ $monster->lvl ?? '—' }}</dd></div>
                        <div><dt>Здоровье</dt><dd class="stat-hp">{{ $monster->hp ?? '—' }}</dd></div>
                        <div><dt>Атака</dt><dd>{{ $monster->attack ?? '—' }}</dd></div>
                        <div><dt>Уворот</dt><dd>{{ $monster->dodge ?? '—' }}</dd></div>
                        <div><dt>Броня</dt><dd>{{ $monster->armor ?? '—' }}</dd></div>
                        <div><dt>Урон</dt><dd>@if($monster->min_dmg || $monster->max_dmg){{ $monster->min_dmg }}–{{ $monster->max_dmg }}@else—@endif</dd></div>
                    </dl>
                </section>

                <section class="panel" aria-labelledby="loc-title">
                    <div class="panel-head">
                        <h2 id="loc-title">@include('partials.icon', ['name' => 'pin']) Локации</h2>
                        <span class="count">{{ $monster->locations->count() }}</span>
                    </div>
                    @if($monster->locations->count())
                        <ul class="link-list">
                            @foreach($monster->locations as $location)
                                <li>
                                    <a href="{{ route('skazanie.location', ['id' => $location->id]) }}">{{ $location->name }}</a>
                                    @if($location->link)
                                        <a class="map-link" href="{{ $location->link }}" target="_blank" rel="noopener">Карта @include('partials.icon', ['name' => 'external'])</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Нет информации</p>
                    @endif
                </section>

                <section class="panel" aria-labelledby="drop-title">
                    <div class="panel-head">
                        <h2 id="drop-title">@include('partials.icon', ['name' => 'gift']) Добыча</h2>
                        <span class="count">{{ $drop->count() }}</span>
                    </div>
                    @if($drop->count())
                        <ul class="tiles">
                            @foreach($drop as $item)
                                <li>
                                    <a class="tile" href="{{ route('skazanie.item.details', ['id' => $item->id]) }}">
                                        @include('partials.thumb', ['src' => $item->image, 'alt' => ''])
                                        <span class="tile-body">
                                            <span class="tile-name">{{ $item->name }}</span>
                                            @if($item->pivot->quantity)<span class="tile-meta">× {{ $item->pivot->quantity }}</span>@endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Нет дропа</p>
                    @endif
                </section>
            </div>
        </div>

        <section class="panel" aria-labelledby="levels-title">
            <div class="panel-head">
                <h2 id="levels-title">@include('partials.icon', ['name' => 'chart']) Все уровни: {{ $parentMonster->name }}</h2>
            </div>
            @include('skazanie.partials.monster-table', [
                'rows' => $parentMonster->children,
                'parentId' => $parentMonster->id,
                'currentId' => $monster->id,
                'caption' => 'Уровни монстра ' . $parentMonster->name,
            ])
        </section>
    </div>
@endsection
