@extends('layout/base')

@php
    $regular = $artifacts->filter(fn ($a) => $a->itemArtifact && !$a->itemArtifact->premium);
    $premium = $artifacts->filter(fn ($a) => $a->itemArtifact && $a->itemArtifact->premium);
    $groups = [
        ['id' => 'regular', 'title' => 'Игровые', 'icon' => 'gem', 'class' => '', 'items' => $regular],
        ['id' => 'premium', 'title' => 'Премиум', 'icon' => 'sparkle', 'class' => 'is-premium', 'items' => $premium],
    ];
@endphp

@section('breadcrumbs')
    <li aria-current="page">Артефакты</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'gem']) Сокровищница
@endsection
@section('title', 'Артефакты')
@section('lead', 'Амулеты, талисманы и реликвии с бонусами к характеристикам. Отсортированы по минимальному уровню.')
@section('hero_meta')
    <span class="badge is-gold">{{ $regular->count() }} игровых</span>
    <span class="badge is-premium">{{ $premium->count() }} премиум</span>
@endsection

@section('content')
    <div class="stack-lg" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="artifact-search" class="visually-hidden">Найти артефакт</label>
                <input type="search" id="artifact-search" data-filter-input placeholder="Название артефакта… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $regular->count() + $premium->count() }}</span></span>
        </div>

        @foreach($groups as $group)
            <section class="panel {{ $group['class'] }}" aria-labelledby="{{ $group['id'] }}-title" data-filter-group>
                <div class="panel-head">
                    <h2 id="{{ $group['id'] }}-title">@include('partials.icon', ['name' => $group['icon']]) {{ $group['title'] }}</h2>
                    <span class="count" data-filter-count>{{ $group['items']->count() }}</span>
                </div>
                <ul class="card-grid">
                    @foreach($group['items'] as $artifact)
                        <li data-filter-item data-name="{{ $artifact->name }}">
                            <article class="item-card">
                                @include('partials.thumb', ['src' => $artifact->image, 'alt' => '', 'size' => 'lg'])
                                <div class="item-card-title">
                                    <a href="{{ route('skazanie.item.details', ['id' => $artifact->id]) }}">{{ $artifact->name }}</a>
                                    @if($artifact->itemArtifact->lvl)
                                        <span class="badge {{ $artifact->itemArtifact->premium ? 'is-premium' : 'is-gold' }}" title="Минимальный уровень">ур. {{ $artifact->itemArtifact->lvl }}</span>
                                    @endif
                                </div>
                                @include('skazanie.partials.artifact-bonuses', ['artifact' => $artifact->itemArtifact])
                            </article>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p class="filter-empty" data-filter-empty hidden>Артефакт не найден.</p>
    </div>
@endsection
