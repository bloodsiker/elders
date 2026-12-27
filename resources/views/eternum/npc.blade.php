@extends('layout/base')

@php
    use App\Support\Eternum;
    $where = $npc->hide_location ? null : $npc->location;
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.npcs') }}">НПС</a></li>
    <li aria-current="page">{{ $npc->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'users']) НПС
@endsection
@section('title', $npc->name)
@section('hero_meta')
    @if($where)
        <a class="badge is-info" href="{{ route('eternum.location', ['id' => $where->id]) }}">@include('partials.icon', ['name' => 'pin']) {{ $where->name }}@if($where->map) · {{ $where->map->name }}@endif</a>
    @endif
@endsection

@section('content')
    <div class="split-wide">
        <div class="stack">
            <figure class="portrait">
                @if($npc->imageUrl())
                    <img src="{{ $npc->imageUrl() }}" alt="{{ $npc->name }}">
                @else
                    @include('partials.icon', ['name' => 'users'])
                @endif
            </figure>
        </div>
        <div class="stack">
            @if($npc->description)
                <section class="panel"><div class="prose">{!! \App\Support\Eternum::richText($npc->description) !!}</div></section>
            @endif

            @foreach(['startQuests' => 'Выдаёт квесты', 'completeQuests' => 'Принимает квесты'] as $rel => $title)
                @if($npc->{$rel}->isNotEmpty())
                    <section class="panel" aria-labelledby="{{ $rel }}-title">
                        <div class="panel-head">
                            <h2 id="{{ $rel }}-title">@include('partials.icon', ['name' => 'scroll']) {{ $title }}</h2>
                            <span class="count">{{ $npc->{$rel}->count() }}</span>
                        </div>
                        <ul class="link-list">
                            @foreach($npc->{$rel} as $quest)
                                <li><a href="{{ route('eternum.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a><span class="muted">{{ Eternum::label('quest_type', $quest->type) }}</span></li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endforeach
        </div>
    </div>
@endsection
