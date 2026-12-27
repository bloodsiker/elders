@extends('layout/base')

@php use App\Support\Eternum; @endphp

@section('breadcrumbs')
    <li aria-current="page">Квесты</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'scroll']) Задания
@endsection
@section('title', 'Квесты')
@section('lead', 'Сюжетные, повторяемые, репутационные и клановые задания: кто выдаёт и какую награду ждать.')
@section('hero_meta')
    <span class="badge is-gold">{{ $quests->count() }} квестов</span>
@endsection

@section('content')
    <div class="stack-lg" data-filter>
        <div class="panel stack">
            <div class="toolbar">
                <div class="search-field">
                    @include('partials.icon', ['name' => 'search'])
                    <label for="quest-search" class="visually-hidden">Найти квест</label>
                    <input type="search" id="quest-search" data-filter-input placeholder="Название квеста или НПС… (нажмите /)" autocomplete="off">
                </div>
                <span class="count">Найдено: <span data-filter-count>{{ $quests->count() }}</span></span>
            </div>
            <fieldset class="chip-group">
                <legend>Тип квеста</legend>
                <label class="chip"><input type="radio" name="quest-type" value="all" data-filter-type checked> Все</label>
                @foreach($groups as $type => $group)
                    <label class="chip">
                        <input type="radio" name="quest-type" value="{{ $type }}" data-filter-type>
                        {{ Eternum::label('quest_type', $type) }} <span class="count">{{ $group->count() }}</span>
                    </label>
                @endforeach
            </fieldset>
        </div>

        @foreach($groups as $type => $group)
            <section class="panel" aria-labelledby="qt-{{ $type }}" data-filter-group>
                <div class="panel-head">
                    <h2 id="qt-{{ $type }}">@include('partials.icon', ['name' => 'scroll']) {{ Eternum::label('quest_type', $type) }}</h2>
                    <span class="count" data-filter-count>{{ $group->count() }}</span>
                </div>
                <ul class="quest-list">
                    @foreach($group as $quest)
                        @php $rewards = $quest->rewards; @endphp
                        <li data-filter-item data-type="{{ $quest->type }}" data-name="{{ $quest->title }} {{ $quest->startNpc?->name }}">
                            <article class="quest-card">
                                <h3><a href="{{ route('eternum.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a></h3>
                                @if($quest->startNpc)
                                    <dl class="quest-meta">
                                        <dt>@include('partials.icon', ['name' => 'users']) Выдаёт</dt>
                                        <dd><a href="{{ route('eternum.npc', ['id' => $quest->startNpc->id]) }}">{{ $quest->startNpc->name }}</a></dd>
                                    </dl>
                                @endif
                                @if($rewards->isNotEmpty())
                                    <div class="reward">
                                        @include('partials.icon', ['name' => 'gift'])
                                        <div>
                                            @foreach($rewards as $r)
                                                <span>@if($r->type === 'money')@include('eternum.partials.money', ['amount' => $r->amount])@elseif($r->type === 'item' && $r->item){{ $r->item->name }}@if($r->amount > 1) ×{{ number_format($r->amount, 0, ',', ' ') }}@endif @else{{ Eternum::label('reward', $r->type) }}@if($r->amount) {{ number_format($r->amount, 0, ',', ' ') }}@endif @endif</span>@if(!$loop->last) · @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </article>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p class="filter-empty" data-filter-empty hidden>Квест не найден.</p>
    </div>
@endsection
