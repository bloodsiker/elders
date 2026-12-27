@extends('layout/base')

@section('breadcrumbs')
    <li><a href="{{ route('skazanie.maps') }}">Карты</a></li>
    @if($location->parent)
        <li><a href="{{ route('skazanie.location', ['id' => $location->parent->id]) }}">{{ $location->parent->name }}</a></li>
    @endif
    <li aria-current="page">{{ $location->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'pin']) Локация
@endsection
@section('title', $location->name)
@section('hero_meta')
    @if($location->link)
        <a class="btn primary sm" href="{{ $location->link }}" target="_blank" rel="noopener">
            @include('partials.icon', ['name' => 'map']) Открыть карту
        </a>
    @endif
    <span class="badge is-boss">{{ $location->monsters->count() }} монстров</span>
    <span class="badge is-gold">{{ $location->items->count() }} предметов</span>
    <span class="badge is-info">{{ $location->nps->count() }} НПС</span>
@endsection

@section('content')
    <div class="stack-lg">
        @if($location->children->count())
            <section class="panel" aria-labelledby="sub-title">
                <div class="panel-head">
                    <h2 id="sub-title">@include('partials.icon', ['name' => 'map']) Вложенные локации</h2>
                    <span class="count">{{ $location->children->count() }}</span>
                </div>
                <ul class="tiles">
                    @foreach($location->children as $child)
                        <li>
                            <a class="tile" href="{{ route('skazanie.location', ['id' => $child->id]) }}">
                                <span class="initial">{{ mb_substr($child->name, 0, 1) }}</span>
                                <span class="tile-body"><span class="tile-name">{{ $child->name }}</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="panel" aria-labelledby="monsters-title">
            <div class="panel-head">
                <h2 id="monsters-title">@include('partials.icon', ['name' => 'skull']) Монстры локации</h2>
                <span class="count">{{ $location->monsters->count() }}</span>
            </div>
            @if($location->monsters->count())
                @include('skazanie.partials.monster-table', [
                    'rows' => $location->monsters,
                    'parentId' => null,
                    'currentId' => null,
                    'caption' => 'Монстры локации ' . $location->name,
                ])
            @else
                <p class="empty">@include('partials.icon', ['name' => 'info']) На локации нет монстров</p>
            @endif
        </section>

        <div class="split">
            <section class="panel" aria-labelledby="items-title">
                <div class="panel-head">
                    <h2 id="items-title">@include('partials.icon', ['name' => 'package']) Предметы на локации</h2>
                    <span class="count">{{ $location->items->count() }}</span>
                </div>
                @if($location->items->count())
                    <ul class="tiles">
                        @foreach($location->items as $item)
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
                    <p class="empty">@include('partials.icon', ['name' => 'info']) На локации нет предметов</p>
                @endif
            </section>

            <section class="panel" aria-labelledby="nps-title">
                <div class="panel-head">
                    <h2 id="nps-title">@include('partials.icon', ['name' => 'users']) НПС</h2>
                    <span class="count">{{ $location->nps->count() }}</span>
                </div>
                @if($location->nps->count())
                    <ul class="link-list">
                        @foreach($location->nps as $npc)
                            <li>
                                <span class="text-strong">{{ $npc->name }}</span>
                                <span class="muted">{{ $npc->location_number }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty">@include('partials.icon', ['name' => 'info']) На локации нет НПС</p>
                @endif
            </section>
        </div>
    </div>
@endsection
