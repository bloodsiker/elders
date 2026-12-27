@extends('layout/base')

@php
    use App\Support\Eternum;
    $rarityOrder = ['common', 'uncommon', 'rare', 'epic', 'legendary', 'heroic'];
@endphp

@section('breadcrumbs')
    <li aria-current="page">Предметы</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'package']) Снаряжение и ресурсы
@endsection
@section('title', 'Предметы')
@section('lead', 'Оружие, броня, украшения, ресурсы и расходники: характеристики, требования и где добыть.')
@section('hero_meta')
    <span class="badge is-gold">{{ number_format($totalItems, 0, ',', ' ') }} предметов</span>
@endsection

@section('content')
    <div class="stack" data-infinite>
        {{-- Works without JS as a plain GET form; with JS filters apply instantly --}}
        <form class="panel stack" method="get" action="{{ route('eternum.items') }}" data-infinite-form role="search" aria-label="Фильтр предметов">
            <div class="toolbar">
                <div class="search-field">
                    @include('partials.icon', ['name' => 'search'])
                    <label for="item-search" class="visually-hidden">Найти предмет</label>
                    <input type="search" id="item-search" name="q" value="{{ $filters['q'] }}" maxlength="100"
                           placeholder="Название предмета… (нажмите /)" autocomplete="off" data-filter-hotkey>
                </div>
                <span class="count" aria-live="polite">Найдено: <span data-infinite-total>{{ number_format($items->total(), 0, ',', ' ') }}</span></span>
                <noscript><button type="submit" class="btn sm">Найти</button></noscript>
            </div>

            <fieldset class="chip-group">
                <legend>Категория</legend>
                <label class="chip">
                    <input type="radio" name="group" value="all" @checked($filters['group'] === 'all')> Все
                </label>
                @foreach(Eternum::ITEM_GROUPS as $key => $group)
                    @if(($groupCounts[$key] ?? 0) > 0)
                        <label class="chip">
                            <input type="radio" name="group" value="{{ $key }}" @checked($filters['group'] === $key)>
                            {{ $group['label'] }} <span class="count">{{ $groupCounts[$key] }}</span>
                        </label>
                    @endif
                @endforeach
            </fieldset>

            <fieldset class="chip-group">
                <legend>Редкость</legend>
                <label class="chip">
                    <input type="radio" name="rarity" value="all" @checked($filters['rarity'] === 'all')> Любая редкость
                </label>
                @foreach($rarityOrder as $rarity)
                    @if(($rarityCounts[$rarity] ?? 0) > 0)
                        <label class="chip">
                            <input type="radio" name="rarity" value="{{ $rarity }}" @checked($filters['rarity'] === $rarity)>
                            <span class="rarity-text" data-rarity="{{ $rarity }}">{{ Eternum::label('rarity', $rarity) }}</span>
                            <span class="count">{{ $rarityCounts[$rarity] }}</span>
                        </label>
                    @endif
                @endforeach
            </fieldset>
        </form>

        <ul class="tiles" data-infinite-list aria-busy="false">
            @include('eternum.partials.item-list', ['items' => $items])
        </ul>

        <p class="filter-empty" data-infinite-empty @if($items->total() > 0) hidden @endif>Ничего не найдено. Попробуйте другое название или фильтр.</p>

        <div class="infinite-more" data-infinite-sentinel @if(!$items->hasMorePages()) hidden @endif>
            <a class="btn" href="{{ $nextUrl }}" data-infinite-next>Показать ещё</a>
        </div>
    </div>
@endsection
