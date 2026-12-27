@extends('layout/base')

@php
    $isSearch = request()->routeIs('skazanie.search');
    $searchQuery = $isSearch ? request('search') : null;
    $selected = $selectCategory ?? null;
@endphp

@section('breadcrumbs')
    @if($isSearch || $selected)
        <li><a href="{{ route('skazanie.quests') }}">Квесты</a></li>
        <li aria-current="page">{{ $isSearch ? 'Поиск' : $selected->name }}</li>
    @else
        <li aria-current="page">Квесты</li>
    @endif
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'scroll']) {{ $isSearch ? 'Поиск по квестам' : 'Задания' }}
@endsection
@section('title')
    @if($isSearch)
        «{{ $searchQuery }}»
    @elseif($selected)
        {{ $selected->name }}
    @else
        Квесты
    @endif
@endsection
@section('lead')
    @if($isSearch)
        Найдено квестов: {{ $quests->count() }}
    @else
        У кого взять задание, где искать НПС и какую награду ждать.
    @endif
@endsection

@section('content')
    <div class="with-sidebar">
        @include('skazanie.partials.quest-sidebar', [
            'categories' => $categories,
            'activeId' => $selected?->id,
            'allActive' => !$isSearch && !$selected,
        ])

        <div class="stack">
            @if($quests->isEmpty())
                <p class="empty">@include('partials.icon', ['name' => 'info']) {{ $isSearch ? 'По вашему запросу ничего не найдено.' : 'В этой категории пока нет квестов.' }}</p>
            @else
                <ul class="quest-list">
                    @foreach($quests as $quest)
                        <li>
                            <article class="quest-card">
                                <h3><a href="{{ route('skazanie.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a></h3>
                                <dl class="quest-meta">
                                    <dt>@include('partials.icon', ['name' => 'users']) НПС</dt>
                                    <dd>{{ $quest->npc?->name ?? '—' }}</dd>
                                    <dt>@include('partials.icon', ['name' => 'pin']) Локация</dt>
                                    <dd>
                                        @if($quest->npc)
                                            @foreach($quest->npc->locations as $location)
                                                <a href="{{ route('skazanie.location', ['id' => $location->id]) }}">{{ $location->name }}</a>@if(!$loop->last), @endif
                                            @endforeach
                                            @if($quest->npc->location_number)
                                                <span class="muted">[{{ $quest->npc->location_number }}]</span>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </dd>
                                </dl>
                                @if($quest->reward)
                                    <div class="reward">
                                        @include('partials.icon', ['name' => 'gift'])
                                        <div>{!! $quest->reward !!}</div>
                                    </div>
                                @endif
                            </article>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
