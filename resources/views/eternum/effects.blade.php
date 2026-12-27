@extends('layout/base')

@php
    use App\Support\Eternum;
    $groups = $effects->groupBy('type')->sortKeys()
        ->map(fn ($g) => $g->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values());
    $fmtSeconds = fn ($s) => $s >= 3600 ? round($s / 3600, 1) . ' ч' : ($s >= 60 ? round($s / 60) . ' мин' : $s . ' с');
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.magic') }}">Магия</a></li>
    <li aria-current="page">Эффекты</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'flame']) Магия
@endsection
@section('title', 'Эффекты')
@section('lead', 'Баффы и дебаффы: что усиливают или ослабляют, урон за тик, накопление и возможность снятия.')
@section('hero_meta')
    @foreach($groups as $type => $group)
        <span class="badge {{ $type === 'debuff' ? 'is-boss' : 'is-gold' }}">{{ $group->count() }} {{ $type === 'debuff' ? 'дебаффов' : 'баффов' }}</span>
    @endforeach
@endsection

@section('content')
    <div class="stack-lg" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="eff-search" class="visually-hidden">Найти эффект</label>
                <input type="search" id="eff-search" data-filter-input placeholder="Название эффекта… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $effects->count() }}</span></span>
        </div>

        @foreach($groups as $type => $group)
            @php $isDebuff = $type === 'debuff'; @endphp
            <section class="panel {{ $isDebuff ? 'is-boss' : '' }}" aria-labelledby="ef-{{ $type }}" data-filter-group>
                <div class="panel-head">
                    <h2 id="ef-{{ $type }}">@include('partials.icon', ['name' => $isDebuff ? 'skull' : 'sparkle']) {{ $isDebuff ? 'Дебаффы' : 'Баффы' }}</h2>
                    <span class="count" data-filter-count>{{ $group->count() }}</span>
                </div>
                <ul class="card-grid">
                    @foreach($group as $effect)
                        @php
                            $mods = $effect->modifiers();
                            $spells = $usedBySpells[$effect->id] ?? 0;
                            $monsters = $usedByMonsters[$effect->id] ?? 0;
                        @endphp
                        <li data-filter-item data-name="{{ $effect->name }}" id="effect-{{ $effect->id }}">
                            <article class="effect-card {{ $isDebuff ? 'is-debuff' : '' }}">
                                <header class="effect-head">
                                    @include('partials.thumb', ['src' => $effect->imageUrl(), 'alt' => ''])
                                    <div class="effect-title">
                                        <h3>{{ $effect->name }}</h3>
                                        @if($effect->active_type && mb_strtolower(Eternum::label('effect_active', $effect->active_type)) !== mb_strtolower($effect->name))
                                            <span class="badge {{ $isDebuff ? 'is-boss' : 'is-gold' }}">{{ Eternum::label('effect_active', $effect->active_type) }}</span>
                                        @endif
                                    </div>
                                </header>

                                @if($effect->description)
                                    <div class="effect-desc">{!! Eternum::richText($effect->description) !!}</div>
                                @endif

                                @if($mods)
                                    <ul class="mod-list" aria-label="Изменение характеристик">
                                        @foreach($mods as $mod)
                                            <li class="{{ $mod['value'] < 0 ? 'is-negative' : 'is-positive' }}">
                                                {{ $mod['label'] }}
                                                <b>{{ $mod['value'] > 0 ? '+' : '' }}{{ $mod['value'] }}{{ $mod['percent'] ? '%' : '' }}</b>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <dl class="effect-facts">
                                    @if($effect->duration)
                                        <div><dt>@include('partials.icon', ['name' => 'clock'])<span class="visually-hidden">Длительность</span></dt><dd>{{ $fmtSeconds($effect->duration) }}</dd></div>
                                    @endif
                                    @if($effect->value_per_tick)
                                        <div><dt>@include('partials.icon', ['name' => 'flame'])<span class="visually-hidden">Значение за тик</span></dt><dd>{{ $effect->value_per_tick }} / {{ $effect->tick_interval ?: 1 }} с</dd></div>
                                    @endif
                                    @if($effect->is_stackable)
                                        <div><dt>@include('partials.icon', ['name' => 'layers'])<span class="visually-hidden">Накопление</span></dt><dd>до {{ $effect->max_stacks }} стаков</dd></div>
                                    @endif
                                    <div><dt>@include('partials.icon', ['name' => 'shield'])<span class="visually-hidden">Снятие</span></dt><dd>{{ $effect->is_dispellable ? 'снимается' : 'не снимается' }}</dd></div>
                                    @if($spells || $monsters)
                                        <div class="effect-used">
                                            <dt class="visually-hidden">Источник</dt>
                                            <dd>
                                                @if($spells){{ $spells }} {{ trans_choice('заклинание|заклинания|заклинаний', $spells, [], 'ru') }}@endif
                                                @if($spells && $monsters) · @endif
                                                @if($monsters){{ $monsters }} {{ trans_choice('монстр|монстра|монстров', $monsters, [], 'ru') }}@endif
                                            </dd>
                                        </div>
                                    @endif
                                </dl>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p class="filter-empty" data-filter-empty hidden>Эффект не найден.</p>
    </div>
@endsection
