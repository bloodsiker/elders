@extends('layout/base')

@php
    $typeLabels = [
        'resource' => 'Ресурсы',
        'weapon'   => 'Оружие',
        'armor'    => 'Броня',
        'artifact' => 'Артефакты',
        'ring'     => 'Кольца',
        'necklace' => 'Ожерелья',
        'quest'    => 'Квестовые',
        'key'      => 'Ключи',
    ];
    $typeCounts = $items->countBy('type');
@endphp

@section('breadcrumbs')
    <li aria-current="page">Предметы</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'package']) Снаряжение и ресурсы
@endsection
@section('title', 'Предметы')
@section('lead', 'Ресурсы, оружие, ключи и квестовые вещи: где найти и с кого выпадают.')
@section('hero_meta')
    <span class="badge is-gold">{{ $items->count() }} предметов</span>
@endsection

@section('content')
    <div class="stack" data-filter>
        <div class="panel stack">
            <div class="toolbar">
                <div class="search-field">
                    @include('partials.icon', ['name' => 'search'])
                    <label for="item-search" class="visually-hidden">Найти предмет</label>
                    <input type="search" id="item-search" data-filter-input placeholder="Например, рубин… (нажмите /)" autocomplete="off">
                </div>
                <span class="count">Найдено: <span data-filter-count>{{ $items->count() }}</span></span>
            </div>
            <fieldset class="chip-group">
                <legend>Категория</legend>
                <label class="chip">
                    <input type="radio" name="item-type" value="all" data-filter-type checked>
                    Все <span class="count">{{ $items->count() }}</span>
                </label>
                @foreach($typeLabels as $type => $label)
                    @if(($typeCounts[$type] ?? 0) > 0)
                        <label class="chip">
                            <input type="radio" name="item-type" value="{{ $type }}" data-filter-type>
                            {{ $label }} <span class="count">{{ $typeCounts[$type] }}</span>
                        </label>
                    @endif
                @endforeach
            </fieldset>
        </div>

        <ul class="tiles">
            @foreach($items as $item)
                <li data-filter-item data-name="{{ $item->name }}" data-type="{{ $item->type }}">
                    <a class="tile" href="{{ route('skazanie.item.details', ['id' => $item->id]) }}">
                        @include('partials.thumb', ['src' => $item->image, 'alt' => ''])
                        <span class="tile-body">
                            <span class="tile-name">{{ $item->name }}</span>
                            <span class="tile-meta">{{ $typeLabels[$item->type] ?? $item->type }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="filter-empty" data-filter-empty hidden>Ничего не найдено. Попробуйте другое название или категорию.</p>
    </div>
@endsection
