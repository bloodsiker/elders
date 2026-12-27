@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">НПС</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'users']) Персонажи
@endsection
@section('title', 'НПС')
@section('lead', 'Неигровые персонажи «Вечности»: где их найти и какие задания они дают.')
@section('hero_meta')
    <span class="badge is-gold">{{ $npcs->count() }} персонажей</span>
@endsection

@section('content')
    <div class="stack" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="npc-search" class="visually-hidden">Найти НПС</label>
                <input type="search" id="npc-search" data-filter-input placeholder="Имя или локация… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $npcs->count() }}</span></span>
        </div>

        <ul class="card-grid">
            @foreach($npcs as $npc)
                @php $where = $npc->hide_location ? null : $npc->location; @endphp
                <li data-filter-item data-name="{{ $npc->name }} {{ $where?->name }} {{ $where?->map?->name }}">
                    <article class="item-card">
                        @include('partials.thumb', ['src' => $npc->thumbUrl(), 'alt' => '', 'size' => 'lg'])
                        <div class="item-card-title">
                            <a href="{{ route('eternum.npc', ['id' => $npc->id]) }}">{{ $npc->name }}</a>
                            @if($npc->start_quests_count)
                                <span class="badge is-gold" title="Выдаёт квесты">{{ $npc->start_quests_count }} кв.</span>
                            @endif
                        </div>
                        <p class="muted">
                            @if($where)
                                @include('partials.icon', ['name' => 'pin'])
                                <a href="{{ route('eternum.location', ['id' => $where->id]) }}">{{ $where->name }}</a>@if($where->map), {{ $where->map->name }}@endif
                            @else
                                Местоположение скрыто
                            @endif
                        </p>
                    </article>
                </li>
            @endforeach
        </ul>

        <p class="filter-empty" data-filter-empty hidden>Никого не нашли.</p>
    </div>
@endsection
