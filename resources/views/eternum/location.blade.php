@extends('layout/base')

@php use App\Models\Eternum\Location; @endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.maps') }}">Карты</a></li>
    @if($location->map)
        <li><a href="{{ route('eternum.map', ['id' => $location->map->id]) }}">{{ $location->map->name }}</a></li>
    @endif
    <li aria-current="page">{{ $location->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'pin']) Локация
@endsection
@section('title', $location->name)
@section('hero_meta')
    @if($location->gameMapUrl())
        <a class="btn primary sm" href="{{ $location->gameMapUrl() }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'map']) Показать на карте в игре @include('partials.icon', ['name' => 'external'])</a>
    @endif
    <span class="badge is-gold">{{ $location->number() }}</span>
    @if($location->map)<span class="badge">{{ $location->map->name }}</span>@endif
    @if($location->dungeon)<a class="badge is-boss" href="{{ route('eternum.dungeon', ['id' => $location->dungeon->id]) }}">Подземелье: {{ $location->dungeon->name }}</a>@endif
    @if($location->is_locked)<span class="badge">Закрытая локация</span>@endif
@endsection

@section('content')
    <div class="stack-lg">
        @if($location->imageUrl() || $location->description)
            <div class="split-wide">
                @if($location->imageUrl())
                    <figure class="portrait"><img src="{{ $location->imageUrl() }}" alt="{{ $location->name }}"></figure>
                @endif
                @if($location->description)
                    <section class="panel"><div class="prose">{!! \App\Support\Eternum::richText($location->description) !!}</div></section>
                @endif
            </div>
        @endif

        @if(count($exits))
            <section class="panel" aria-labelledby="exits-title">
                <div class="panel-head">
                    <h2 id="exits-title">@include('partials.icon', ['name' => 'compass']) Переходы</h2>
                </div>
                <nav class="exits" aria-labelledby="exits-title">
                    @foreach($exits as $dir => $neighbour)
                        <a class="exit" href="{{ route('eternum.location', ['id' => $neighbour->id]) }}">
                            <span class="dir">{{ Location::DIRECTIONS[$dir] }}</span>
                            <span title="{{ $neighbour->name }}">{{ $neighbour->number() }}</span>
                        </a>
                    @endforeach
                </nav>
            </section>
        @endif

        <div class="split">
            <section class="panel" aria-labelledby="mon-title">
                <div class="panel-head">
                    <h2 id="mon-title">@include('partials.icon', ['name' => 'skull']) Монстры</h2>
                    <span class="count">{{ $monsters->count() }}</span>
                </div>
                @if($monsters->isNotEmpty())
                    <ul class="tiles">
                        @foreach($monsters as $monster)
                            <li>@include('eternum.partials.monster-tile', ['monster' => $monster])</li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty">@include('partials.icon', ['name' => 'info']) Здесь спокойно — монстров нет</p>
                @endif
            </section>

            <section class="panel" aria-labelledby="npc-title">
                <div class="panel-head">
                    <h2 id="npc-title">@include('partials.icon', ['name' => 'users']) НПС</h2>
                    <span class="count">{{ $location->npcs->count() }}</span>
                </div>
                @if($location->npcs->isNotEmpty())
                    <ul class="tiles">
                        @foreach($location->npcs as $npc)
                            <li>
                                <a class="tile" href="{{ route('eternum.npc', ['id' => $npc->id]) }}">
                                    @include('partials.thumb', ['src' => $npc->thumbUrl(), 'alt' => ''])
                                    <span class="tile-body"><span class="tile-name">{{ $npc->name }}</span></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty">@include('partials.icon', ['name' => 'info']) НПС нет</p>
                @endif
            </section>
        </div>
    </div>
@endsection
