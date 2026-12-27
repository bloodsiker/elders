@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">Монстры</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'skull']) Бестиарий
@endsection
@section('title', 'Монстры и боссы')
@section('lead', 'Все обитатели мира «Вечности»: характеристики, стихии, добыча и места обитания.')
@section('hero_meta')
    <span class="badge is-gold">{{ $regular->count() }} монстров</span>
    <span class="badge is-boss">{{ $bosses->count() }} боссов</span>
@endsection

@section('content')
    <div class="stack-lg" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="monster-search" class="visually-hidden">Найти монстра</label>
                <input type="search" id="monster-search" data-filter-input placeholder="Найти монстра… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $regular->count() + $bosses->count() }}</span></span>
        </div>

        @if($bosses->isNotEmpty())
            <section class="panel is-boss" aria-labelledby="bosses-title" data-filter-group>
                <div class="panel-head">
                    <h2 id="bosses-title">@include('partials.icon', ['name' => 'crown']) Боссы</h2>
                    <span class="count" data-filter-count>{{ $bosses->count() }}</span>
                </div>
                <ul class="tiles">
                    @foreach($bosses as $boss)
                        <li data-filter-item data-name="{{ $boss->name }}">@include('eternum.partials.monster-tile', ['monster' => $boss, 'bossMark' => false])</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="panel" aria-labelledby="regular-title" data-filter-group>
            <div class="panel-head">
                <h2 id="regular-title">@include('partials.icon', ['name' => 'skull']) Монстры по уровням</h2>
                <span class="count" data-filter-count>{{ $regular->count() }}</span>
            </div>
            <div class="letter-groups">
                @foreach($brackets as $range => $group)
                    <div class="letter-group" data-filter-group>
                        <h3>Уровень {{ $range }}</h3>
                        <ul class="tiles">
                            @foreach($group as $monster)
                                <li data-filter-item data-name="{{ $monster->name }}">@include('eternum.partials.monster-tile', ['monster' => $monster])</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        <p class="filter-empty" data-filter-empty hidden>Ничего не найдено. Попробуйте другое название.</p>
    </div>
@endsection
