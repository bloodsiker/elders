@extends('layout/base')

@php
    use App\Support\Eternum;
    $resists = collect($monster->element_resists ?? [])->filter(fn ($v) => (int) $v !== 0);
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.monsters') }}">Монстры</a></li>
    <li aria-current="page">{{ $monster->name }}</li>
@endsection
@section('eyebrow')
    @if($monster->is_boss)
        @include('partials.icon', ['name' => 'crown']) Босс
    @else
        @include('partials.icon', ['name' => 'skull']) {{ Eternum::label('monster_type', $monster->monster_type) !== '—' ? Eternum::label('monster_type', $monster->monster_type) : 'Монстр' }}
    @endif
@endsection
@section('title', $monster->name)
@section('hero_meta')
    <span class="badge is-gold">ур. {{ $monster->lvl }}</span>
    @if($monster->element)
        <span class="badge" data-element="{{ $monster->element }}">@include('partials.icon', ['name' => 'flame']) {{ Eternum::label('element', $monster->element) }}@if($monster->element_power) {{ $monster->element_power }}@endif</span>
    @endif
    @if($monster->attack_style)
        <span class="badge">{{ Eternum::label('attack_style', $monster->attack_style) }}</span>
    @endif
    @if($monster->passive_type)
        <span class="badge is-premium">{{ Eternum::label('passive', $monster->passive_type) }}@if($monster->passive_value) {{ $monster->passive_value }}%@endif</span>
    @endif
@endsection

@section('content')
    <div class="stack-lg">
        <div class="split-wide">
            <div class="stack">
                <figure class="portrait">
                    @if($monster->imageUrl())
                        <img src="{{ $monster->imageUrl() }}" alt="{{ $monster->name }}">
                    @else
                        @include('partials.icon', ['name' => 'skull'])
                    @endif
                </figure>
                @if($monster->description)
                    <section class="panel">
                        <div class="prose">{!! \App\Support\Eternum::richText($monster->description) !!}</div>
                    </section>
                @endif
            </div>

            <div class="stack">
                <section class="panel" aria-labelledby="stats-title">
                    <div class="panel-head">
                        <h2 id="stats-title">@include('partials.icon', ['name' => 'shield']) Характеристики</h2>
                    </div>
                    <dl class="stats">
                        <div><dt>Уровень</dt><dd>{{ $monster->lvl }}</dd></div>
                        <div><dt>Здоровье</dt><dd class="stat-hp">{{ number_format($monster->hp, 0, ',', ' ') }}</dd></div>
                        <div><dt>Урон</dt><dd>{{ (float) $monster->min_dmg + 0 }}–{{ (float) $monster->max_dmg + 0 }}</dd></div>
                        <div><dt>Броня</dt><dd>{{ $monster->armor }}</dd></div>
                        <div><dt>Уворот</dt><dd>{{ $monster->dodge }}</dd></div>
                        <div><dt>Крит</dt><dd>{{ $monster->critical }}</dd></div>
                        @if($monster->magic_attack)<div><dt>Маг. атака</dt><dd>{{ $monster->magic_attack }}</dd></div>@endif
                        @if($monster->magic_resistance)<div><dt>Маг. сопротивление</dt><dd>{{ $monster->magic_resistance }}</dd></div>@endif
                        <div><dt>Опыт</dt><dd>{{ number_format($monster->exp, 0, ',', ' ') }}</dd></div>
                        @if($monster->max_money)<div><dt>Монеты</dt><dd>@include('eternum.partials.money', ['amount' => $monster->min_money, 'to' => $monster->max_money])</dd></div>@endif
                    </dl>
                    @if($resists->isNotEmpty())
                        <h3 class="visually-hidden">Сопротивления стихиям</h3>
                        <div class="flex-wrap mt-sm">
                            @foreach($resists as $element => $value)
                                <span class="badge" data-element="{{ $element }}">{{ Eternum::label('element', $element) }} {{ $value > 0 ? '+' : '' }}{{ $value }}%</span>
                            @endforeach
                        </div>
                    @endif
                </section>

                @if($monster->effects->isNotEmpty())
                    <section class="panel" aria-labelledby="eff-title">
                        <div class="panel-head">
                            <h2 id="eff-title">@include('partials.icon', ['name' => 'flame']) Накладывает эффекты</h2>
                        </div>
                        <ul class="link-list">
                            @foreach($monster->effects as $me)
                                @continue(!$me->effect)
                                <li>
                                    <span>
                                        <a href="{{ route('eternum.effects') }}#effect-{{ $me->effect->id }}">{{ $me->effect->name }}</a>
                                        <span class="muted">{{ $me->trigger_on_hit ? 'при ударе' : '' }}</span>
                                    </span>
                                    <span class="muted">{{ $me->chance }}%@if($me->duration_seconds) · {{ $me->duration_seconds }} с@endif</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>

        @if($monster->is_boss && ($monster->phases->isNotEmpty() || $monster->mechanics->isNotEmpty()))
            <div class="split">
                @if($monster->phases->isNotEmpty())
                    <section class="panel is-boss" aria-labelledby="phases-title">
                        <div class="panel-head">
                            <h2 id="phases-title">@include('partials.icon', ['name' => 'layers']) Фазы боя</h2>
                        </div>
                        <ol class="timeline">
                            @foreach($monster->phases as $phase)
                                <li>
                                    <div class="phase-head">
                                        <strong>Фаза {{ $phase->phase_number }}</strong>
                                        <span class="badge is-boss">при HP ≤ {{ $phase->hp_threshold }}%</span>
                                    </div>
                                    @if($phase->description)<div>{!! \App\Support\Eternum::richText($phase->description) !!}</div>@endif
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
                @if($monster->mechanics->isNotEmpty())
                    <section class="panel is-boss" aria-labelledby="mech-title">
                        <div class="panel-head">
                            <h2 id="mech-title">@include('partials.icon', ['name' => 'crown']) Механики</h2>
                        </div>
                        <ul class="link-list">
                            @foreach($monster->mechanics as $mech)
                                <li>
                                    <span>
                                        <b>{{ $mech->ability?->name ?? Eternum::label('mechanic', $mech->mechanic_type) }}</b>
                                        @if($mech->ability?->description)<br><span class="muted">{!! \App\Support\Eternum::richText($mech->ability->description) !!}</span>@endif
                                    </span>
                                    <span class="muted nowrap">
                                        @if($mech->trigger_hp_percent) HP ≤ {{ $mech->trigger_hp_percent }}% @endif
                                        @if($mech->trigger_turn) · каждые {{ $mech->trigger_turn }} х. @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif

        <section class="panel" aria-labelledby="drop-title">
            <div class="panel-head">
                <h2 id="drop-title">@include('partials.icon', ['name' => 'gift']) Добыча</h2>
                <span class="count">{{ $drops->count() }}</span>
            </div>
            @if($drops->isNotEmpty())
                <div class="table-wrap {{ $drops->count() > 14 ? 'tall' : '' }}" tabindex="0" role="region" aria-label="Добыча: {{ $monster->name }}">
                    <table class="data stackable">
                        <thead>
                        <tr>
                            <th scope="col">Предмет</th>
                            <th scope="col">Тип</th>
                            <th scope="col" class="num">Кол-во</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($drops as $drop)
                            <tr>
                                <th scope="row">
                                    <span class="cell-media">
                                        @include('partials.thumb', ['src' => $drop->item->imageUrl(), 'alt' => ''])
                                        <a href="{{ route('eternum.item', ['id' => $drop->item->id]) }}" class="rarity-text" data-rarity="{{ $drop->item->rarity }}">{{ $drop->item->name }}</a>
                                    </span>
                                </th>
                                <td data-label="Тип" class="muted">{{ Eternum::label('item_type', $drop->item->type) }}</td>
                                <td data-label="Кол-во" class="num">{{ $drop->min_count == $drop->max_count ? $drop->min_count : $drop->min_count . '–' . $drop->max_count }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="empty">@include('partials.icon', ['name' => 'info']) Добыча не указана</p>
            @endif
        </section>

        <section class="panel" aria-labelledby="loc-title">
            <div class="panel-head">
                <h2 id="loc-title">@include('partials.icon', ['name' => 'pin']) Где обитает</h2>
                <span class="count">{{ $locationsByMap->flatten()->count() }}</span>
            </div>
            @if($locationsByMap->isNotEmpty())
                <div class="letter-groups">
                    @foreach($locationsByMap as $mapName => $locations)
                        <div class="letter-group">
                            @php $gameMap = $locations->first()->map; @endphp
                            <h3 class="flex-wrap">{{ $mapName }} <span class="count">{{ $locations->count() }}</span>
                                @if($gameMap?->gameUrl())<a class="map-link" href="{{ $gameMap->gameUrl() }}" target="_blank" rel="noopener">Карта @include('partials.icon', ['name' => 'external'])</a>@endif
                            </h3>
                            <ul class="tiles">
                                @foreach($locations as $location)
                                    <li>@include('eternum.partials.location-tile', ['location' => $location])</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="empty">@include('partials.icon', ['name' => 'info']) Не встречается на открытых локациях</p>
            @endif
        </section>

        @if($quests->isNotEmpty())
            <section class="panel" aria-labelledby="q-title">
                <div class="panel-head">
                    <h2 id="q-title">@include('partials.icon', ['name' => 'scroll']) Нужен в квестах</h2>
                </div>
                <ul class="link-list">
                    @foreach($quests as $quest)
                        <li><a href="{{ route('eternum.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a><span class="muted">{{ Eternum::label('quest_type', $quest->type) }}</span></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
