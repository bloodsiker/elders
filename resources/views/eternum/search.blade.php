@extends('layout/base')

@php
    $total = collect($results)->sum(fn ($c) => $c->count());
    $sections = [
        'monsters' => ['Монстры', 'skull'],
        'items' => ['Предметы', 'package'],
        'locations' => ['Локации', 'pin'],
        'npcs' => ['НПС', 'users'],
        'quests' => ['Квесты', 'scroll'],
        'spells' => ['Заклинания', 'sparkle'],
    ];
@endphp

@section('breadcrumbs')
    <li aria-current="page">Поиск</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'search']) Поиск по «Вечности»
@endsection
@section('title', $q !== '' ? '«' . $q . '»' : 'Поиск')
@section('lead')
    @if(mb_strlen($q) < 2)
        Введите минимум 2 символа в строку поиска вверху страницы.
    @else
        Найдено результатов: {{ $total }}
    @endif
@endsection

@section('content')
    <div class="stack-lg">
        @if(mb_strlen($q) >= 2 && $total === 0)
            <p class="empty">@include('partials.icon', ['name' => 'info']) Ничего не найдено. Попробуйте другое слово.</p>
        @endif

        @foreach($sections as $key => [$title, $icon])
            @if(!empty($results[$key]) && $results[$key]->isNotEmpty())
                <section class="panel" aria-labelledby="res-{{ $key }}">
                    <div class="panel-head">
                        <h2 id="res-{{ $key }}">@include('partials.icon', ['name' => $icon]) {{ $title }}</h2>
                        <span class="count">{{ $results[$key]->count() }}</span>
                    </div>
                    <ul class="tiles">
                        @foreach($results[$key] as $row)
                            <li>
                                @switch($key)
                                    @case('monsters') @include('eternum.partials.monster-tile', ['monster' => $row]) @break
                                    @case('items') @include('eternum.partials.item-tile', ['item' => $row]) @break
                                    @case('locations')
                                        @include('eternum.partials.location-tile', ['location' => $row, 'meta' => $row->map?->name])
                                        @break
                                    @case('npcs')
                                        <a class="tile" href="{{ route('eternum.npc', ['id' => $row->id]) }}">@include('partials.thumb', ['src' => $row->thumbUrl(), 'alt' => ''])<span class="tile-body"><span class="tile-name">{{ $row->name }}</span></span></a>
                                        @break
                                    @case('quests')
                                        <a class="tile" href="{{ route('eternum.quest', ['id' => $row->id]) }}"><span class="initial">@include('partials.icon', ['name' => 'scroll'])</span><span class="tile-body"><span class="tile-name">{{ $row->title }}</span><span class="tile-meta">{{ \App\Support\Eternum::label('quest_type', $row->type) }}</span></span></a>
                                        @break
                                    @case('spells')
                                        <a class="tile" href="{{ route('eternum.spell', ['id' => $row->id]) }}">@include('partials.thumb', ['src' => $row->imageUrl(), 'alt' => ''])<span class="tile-body"><span class="tile-name">{{ $row->name }}</span><span class="tile-meta">ур. {{ $row->level }}</span></span></a>
                                        @break
                                @endswitch
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach
    </div>
@endsection
