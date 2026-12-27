@extends('layout/base')

@section('breadcrumbs')
    <li><a href="{{ route('eternum.maps') }}">Карты</a></li>
    @if($map->parent)
        <li><a href="{{ route('eternum.map', ['id' => $map->parent->id]) }}">{{ $map->parent->name }}</a></li>
    @endif
    <li aria-current="page">{{ $map->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'map']) Карта
@endsection
@section('title', $map->name)
@section('hero_meta')
    @if($map->gameUrl())
        <a class="btn primary sm" href="{{ $map->gameUrl() }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'map']) Карта в игре @include('partials.icon', ['name' => 'external'])</a>
    @endif
    <span class="badge is-gold">{{ $locations->count() }} локаций</span>
    <span class="badge is-boss">{{ $monsters->count() }} видов монстров</span>
    <span class="badge is-info">{{ $npcs->count() }} НПС</span>
@endsection

@section('content')
    <div class="stack-lg">
        @if($map->children->isNotEmpty())
            <section class="panel" aria-labelledby="sub-title">
                <div class="panel-head">
                    <h2 id="sub-title">@include('partials.icon', ['name' => 'layers']) Вложенные карты</h2>
                </div>
                <ul class="card-grid">
                    @foreach($map->children as $child)
                        <li>@include('eternum.partials.map-card', ['map' => $child])</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if($monsters->isNotEmpty())
            <section class="panel" aria-labelledby="mon-title">
                <div class="panel-head">
                    <h2 id="mon-title">@include('partials.icon', ['name' => 'skull']) Монстры на карте</h2>
                    <span class="count">{{ $monsters->count() }}</span>
                </div>
                <ul class="tiles">
                    @foreach($monsters as $monster)
                        <li>@include('eternum.partials.monster-tile', ['monster' => $monster])</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if($npcs->isNotEmpty())
            <section class="panel" aria-labelledby="npc-title">
                <div class="panel-head">
                    <h2 id="npc-title">@include('partials.icon', ['name' => 'users']) НПС</h2>
                    <span class="count">{{ $npcs->count() }}</span>
                </div>
                <ul class="tiles">
                    @foreach($npcs as $npc)
                        <li>
                            <a class="tile" href="{{ route('eternum.npc', ['id' => $npc->id]) }}">
                                @include('partials.thumb', ['src' => $npc->thumbUrl(), 'alt' => ''])
                                <span class="tile-body"><span class="tile-name">{{ $npc->name }}</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="panel stack" aria-labelledby="loc-title" data-filter>
            <div class="panel-head">
                <h2 id="loc-title">@include('partials.icon', ['name' => 'pin']) Локации</h2>
                <span class="count"><span data-filter-count>{{ $locations->count() }}</span></span>
            </div>
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="loc-search" class="visually-hidden">Найти локацию</label>
                <input type="search" id="loc-search" data-filter-input placeholder="Номер или название локации… (нажмите /)" autocomplete="off">
            </div>
            <ul class="tiles virtual">
                @foreach($locations as $location)
                    @php $mc = $monsterCounts[$location->id] ?? 0; @endphp
                    <li data-filter-item data-name="{{ $location->id }} {{ $location->number() }} {{ $location->name }}">
                        @include('eternum.partials.location-tile', [
                            'location' => $location,
                            'meta' => $mc ? $mc . ' ' . trans_choice('монстр|монстра|монстров', $mc, [], 'ru') : null,
                        ])
                    </li>
                @endforeach
            </ul>
            <p class="filter-empty" data-filter-empty hidden>Локация не найдена.</p>
        </section>
    </div>
@endsection
