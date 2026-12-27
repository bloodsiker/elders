@extends('layout/base')

@php
    $levels = $monster->children->pluck('lvl')->filter();
    $portrait = optional($monster->children->first(fn ($c) => !empty($c->image)))->image;
    $locations = $monster->children->flatMap->locations->unique('id')->sortBy('name');
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('skazanie.monsters') }}">Монстры</a></li>
    <li aria-current="page">{{ $monster->name }}</li>
@endsection
@section('eyebrow')
    @if($monster->is_boss)
        @include('partials.icon', ['name' => 'crown']) Босс
    @else
        @include('partials.icon', ['name' => 'skull']) Монстр
    @endif
@endsection
@section('title', $monster->name)
@section('hero_meta')
    <span class="badge is-gold">{{ $monster->children->count() }} {{ trans_choice('уровень|уровня|уровней', $monster->children->count(), [], 'ru') }}</span>
    @if($levels->isNotEmpty())
        <span class="badge">ур. {{ $levels->min() }}@if($levels->min() !== $levels->max())–{{ $levels->max() }}@endif</span>
    @endif
    @if($locations->isNotEmpty())
        <span class="badge is-info">{{ $locations->count() }} {{ trans_choice('локация|локации|локаций', $locations->count(), [], 'ru') }}</span>
    @endif
@endsection

@section('content')
    <div class="stack-lg">
        <section class="panel" aria-labelledby="levels-title">
            <div class="panel-head">
                <h2 id="levels-title">@include('partials.icon', ['name' => 'chart']) Характеристики по уровням</h2>
            </div>
            @if($monster->children->count())
                @include('skazanie.partials.monster-table', [
                    'rows' => $monster->children,
                    'parentId' => $monster->id,
                    'currentId' => null,
                    'caption' => 'Характеристики монстра ' . $monster->name . ' по уровням',
                ])
            @else
                <p class="empty">@include('partials.icon', ['name' => 'info']) Нет данных об уровнях</p>
            @endif
        </section>

        <div class="split-wide">
            <figure class="portrait">
                @if($portrait)
                    <img src="{{ asset($portrait) }}" alt="{{ $monster->name }}" loading="lazy">
                @else
                    @include('partials.icon', ['name' => 'skull'])
                @endif
            </figure>

            <div class="stack">
                <section class="panel" aria-labelledby="drop-title">
                    <div class="panel-head">
                        <h2 id="drop-title">@include('partials.icon', ['name' => 'gift']) Добыча</h2>
                        <span class="count">{{ $monster->items->count() }}</span>
                    </div>
                    @if($monster->items->count())
                        <ul class="tiles">
                            @foreach($monster->items as $item)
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
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Добыча не известна</p>
                    @endif
                </section>

                <section class="panel" aria-labelledby="loc-title">
                    <div class="panel-head">
                        <h2 id="loc-title">@include('partials.icon', ['name' => 'pin']) Где обитает</h2>
                        <span class="count">{{ $locations->count() }}</span>
                    </div>
                    @if($locations->isNotEmpty())
                        <ul class="link-list">
                            @foreach($locations as $location)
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
            </div>
        </div>
    </div>
@endsection
