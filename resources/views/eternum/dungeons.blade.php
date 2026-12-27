@extends('layout/base')

@php use App\Support\Eternum; @endphp

@section('breadcrumbs')
    <li aria-current="page">Подземелья</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'castle']) Испытания
@endsection
@section('title', 'Подземелья')
@section('lead', 'Линейные подземелья, башни и волны выживания: требования, этапы, монстры и награды.')
@section('hero_meta')
    <span class="badge is-gold">{{ $dungeons->count() }} подземелий</span>
@endsection

@section('content')
    @if($dungeons->isEmpty())
        <p class="empty">@include('partials.icon', ['name' => 'info']) Подземелья пока не открыты.</p>
    @else
        <ul class="card-grid">
            @foreach($dungeons as $dungeon)
                <li>
                    <article class="panel stack">
                        <div class="panel-head">
                            <h2>@include('partials.icon', ['name' => 'castle']) <a href="{{ route('eternum.dungeon', ['id' => $dungeon->id]) }}">{{ $dungeon->name }}</a></h2>
                        </div>
                        <div class="flex-wrap">
                            <span class="badge is-gold">{{ Eternum::label('dungeon_type', $dungeon->type) }}</span>
                            @if($dungeon->tier)<span class="badge">Тир {{ $dungeon->tier }}</span>@endif
                            @if($dungeon->min_level)<span class="badge is-info">с {{ $dungeon->min_level }} ур.</span>@endif
                            @if($dungeon->is_clan_boss)<span class="badge is-boss">Клановый босс</span>@endif
                        </div>
                        @if($dungeon->description)
                            <p class="muted">{{ \Illuminate\Support\Str::limit(strip_tags($dungeon->description), 180) }}</p>
                        @endif
                        <dl class="kv">
                            <dt>Игроков</dt><dd>до {{ $dungeon->max_players }}</dd>
                            @if($dungeon->stages_count)<dt>Этапов</dt><dd>{{ $dungeon->stages_count }}</dd>@endif
                            @if($dungeon->wave_count)<dt>Волн</dt><dd>{{ $dungeon->is_endless ? 'бесконечно' : $dungeon->wave_count }}</dd>@endif
                            @if($dungeon->entryItem)<dt>Вход</dt><dd><a href="{{ route('eternum.item', ['id' => $dungeon->entryItem->id]) }}">{{ $dungeon->entryItem->name }}</a></dd>@endif
                        </dl>
                    </article>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
