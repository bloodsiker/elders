@extends('layout/base')

@php
    use App\Support\Eternum;
    $fmtTime = fn ($s) => $s >= 3600 ? round($s / 3600, 1) . ' ч' : ($s >= 60 ? round($s / 60) . ' мин' : $s . ' с');
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.dungeons') }}">Подземелья</a></li>
    <li aria-current="page">{{ $dungeon->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'castle']) {{ Eternum::label('dungeon_type', $dungeon->type) }} подземелье
@endsection
@section('title', $dungeon->name)
@section('hero_meta')
    @if($dungeon->tier)<span class="badge is-gold">Тир {{ $dungeon->tier }}</span>@endif
    @if($dungeon->min_level)<span class="badge is-info">с {{ $dungeon->min_level }} уровня</span>@endif
    <span class="badge">до {{ $dungeon->max_players }} игроков</span>
    @if($dungeon->is_clan_boss)<span class="badge is-boss">Клановый босс</span>@endif
@endsection

@section('content')
    <div class="stack-lg">
        <div class="split-wide">
            <section class="panel stack" aria-labelledby="info-title">
                <div class="panel-head">
                    <h2 id="info-title">@include('partials.icon', ['name' => 'info']) О подземелье</h2>
                </div>
                @if($dungeon->description)<div class="prose">{!! \App\Support\Eternum::richText($dungeon->description) !!}</div>@endif
                <dl class="stats">
                    @if($dungeon->time_limit_seconds)<div><dt>Лимит времени</dt><dd>{{ $fmtTime($dungeon->time_limit_seconds) }}</dd></div>@endif
                    @if($dungeon->cooldown_seconds)<div><dt>Перезарядка</dt><dd>{{ $fmtTime($dungeon->cooldown_seconds) }}</dd></div>@endif
                    @if($dungeon->wave_count || $dungeon->is_endless)<div><dt>Волн</dt><dd>{{ $dungeon->is_endless ? '∞' : $dungeon->wave_count }}</dd></div>@endif
                    @if($dungeon->boss_every)<div><dt>Босс</dt><dd>каждые {{ $dungeon->boss_every }} в.</dd></div>@endif
                    @if($dungeon->checkpoint_every)<div><dt>Чекпоинт</dt><dd>каждые {{ $dungeon->checkpoint_every }} в.</dd></div>@endif
                </dl>
                @if($dungeon->entryItem)
                    <p>Для входа нужен: <a href="{{ route('eternum.item', ['id' => $dungeon->entryItem->id]) }}" class="rarity-text" data-rarity="{{ $dungeon->entryItem->rarity }}">{{ $dungeon->entryItem->name }}</a></p>
                @endif
            </section>

            @if($dungeon->checkpointRewards->isNotEmpty())
                <section class="panel" aria-labelledby="rw-title">
                    <div class="panel-head">
                        <h2 id="rw-title">@include('partials.icon', ['name' => 'gift']) Награды за волны</h2>
                    </div>
                    <div class="table-wrap">
                        <table class="data">
                            <thead><tr><th scope="col">Предмет</th><th scope="col">Волны</th><th scope="col" class="num">Кол-во</th></tr></thead>
                            <tbody>
                            @foreach($dungeon->checkpointRewards as $r)
                                @continue(!$r->item)
                                <tr>
                                    <th scope="row"><span class="cell-media">@include('partials.thumb', ['src' => $r->item->imageUrl(), 'alt' => ''])<a href="{{ route('eternum.item', ['id' => $r->item->id]) }}" class="rarity-text" data-rarity="{{ $r->item->rarity }}">{{ $r->item->name }}</a></span></th>
                                    <td class="nowrap">@if($r->every_waves)каждые {{ $r->every_waves }}@endif @if($r->wave_from || $r->wave_to) ({{ $r->wave_from ?: 1 }}–{{ $r->wave_to ?: '∞' }})@endif</td>
                                    <td class="num">{{ $r->amount }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        @if($dungeon->stages->isNotEmpty())
            <section class="panel" aria-labelledby="stages-title">
                <div class="panel-head">
                    <h2 id="stages-title">@include('partials.icon', ['name' => 'layers']) Этапы</h2>
                    <span class="count">{{ $dungeon->stages->count() }}</span>
                </div>
                <ol class="timeline">
                    @foreach($dungeon->stages as $stage)
                        <li>
                            <div class="phase-head">
                                <strong>Этап {{ $stage->number }}@if($stage->name): {{ $stage->name }}@endif</strong>
                                @if($stage->total_monsters)<span class="badge">{{ $stage->total_monsters }} монстров</span>@endif
                                @if($stage->time_limit_seconds)<span class="badge">@include('partials.icon', ['name' => 'clock']) {{ $fmtTime($stage->time_limit_seconds) }}</span>@endif
                            </div>
                            @if($stage->monsters->isNotEmpty())
                                <ul class="tiles">
                                    @foreach($stage->monsters as $sm)
                                        @continue(!$sm->monster)
                                        <li>@include('eternum.partials.monster-tile', ['monster' => $sm->monster, 'meta' => 'ур. ' . $sm->monster->lvl . ($sm->quantity > 1 ? ' · ×' . $sm->quantity : '')])</li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif
    </div>
@endsection
