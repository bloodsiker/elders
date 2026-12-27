@extends('layout/base')

@php use App\Support\Eternum; @endphp

@section('breadcrumbs')
    <li aria-current="page">Магия</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'sparkle']) Магия
@endsection
@section('title', 'Заклинания')
@section('lead', 'Атакующие, защитные и лечащие заклинания: мана, урон, перезарядка и требования.')
@section('hero_meta')
    <span class="badge is-gold">{{ $spells->count() }} заклинаний</span>
    <a class="btn sm" href="{{ route('eternum.effects') }}">@include('partials.icon', ['name' => 'flame']) Каталог эффектов</a>
@endsection

@section('content')
    <div class="stack-lg" data-filter>
        <div class="panel stack">
            <div class="toolbar">
                <div class="search-field">
                    @include('partials.icon', ['name' => 'search'])
                    <label for="spell-search" class="visually-hidden">Найти заклинание</label>
                    <input type="search" id="spell-search" data-filter-input placeholder="Название заклинания… (нажмите /)" autocomplete="off">
                </div>
                <span class="count">Найдено: <span data-filter-count>{{ $spells->count() }}</span></span>
            </div>
            <fieldset class="chip-group">
                <legend>Тип заклинания</legend>
                <label class="chip"><input type="radio" name="spell-type" value="all" data-filter-type checked> Все</label>
                @foreach($groups as $type => $group)
                    <label class="chip"><input type="radio" name="spell-type" value="{{ $type }}" data-filter-type> {{ Eternum::label('spell_type', $type) }} <span class="count">{{ $group->count() }}</span></label>
                @endforeach
            </fieldset>
        </div>

        @foreach($groups as $type => $group)
            <section class="panel" aria-labelledby="sp-{{ $type }}" data-filter-group>
                <div class="panel-head">
                    <h2 id="sp-{{ $type }}">@include('partials.icon', ['name' => 'sparkle']) {{ Eternum::label('spell_type', $type) }}</h2>
                    <span class="count" data-filter-count>{{ $group->count() }}</span>
                </div>
                <div class="table-wrap" tabindex="0" role="region" aria-label="{{ Eternum::label('spell_type', $type) }}">
                    <table class="data stackable">
                        <thead>
                        <tr>
                            <th scope="col">Заклинание</th>
                            <th scope="col" class="num">Ур.</th>
                            <th scope="col" class="num">Мана</th>
                            <th scope="col" class="num">Урон / лечение</th>
                            <th scope="col" class="num">Перезарядка</th>
                            <th scope="col">Цель</th>
                            <th scope="col">Школа</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($group as $spell)
                            <tr data-filter-item data-type="{{ $spell->type }}" data-name="{{ $spell->name }}">
                                <th scope="row">
                                    <span class="cell-media">
                                        @include('partials.thumb', ['src' => $spell->imageUrl(), 'alt' => ''])
                                        <span><a href="{{ route('eternum.spell', ['id' => $spell->id]) }}">{{ $spell->name }}</a>@if($spell->is_passive) <span class="badge">пассивное</span>@endif</span>
                                    </span>
                                </th>
                                <td class="num" data-label="Уровень">{{ $spell->level }}</td>
                                <td class="num" data-label="Мана">{{ $spell->mana_cost ?: '—' }}</td>
                                <td class="num nowrap" data-label="Урон / лечение">
                                    @if($spell->max_damage){{ $spell->min_damage }}–{{ $spell->max_damage }}@elseif($spell->base_healing)+{{ $spell->base_healing }}@else—@endif
                                </td>
                                <td class="num" data-label="Перезарядка">{{ $spell->cooldown ? $spell->cooldown . ' х.' : '—' }}</td>
                                <td data-label="Цель">{{ Eternum::label('target', $spell->target_type) }}</td>
                                <td data-label="Школа" class="muted">{{ $spell->skill?->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach

        <p class="filter-empty" data-filter-empty hidden>Заклинание не найдено.</p>
    </div>
@endsection
