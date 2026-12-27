@extends('layout/base')

@section('breadcrumbs')
    <li><a href="{{ route('skazanie.quests') }}">Квесты</a></li>
    @if($quest->category)
        <li><a href="{{ route('skazanie.quest.category', ['slug' => $quest->category->slug]) }}">{{ $quest->category->name }}</a></li>
    @endif
    <li aria-current="page">Квест</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'scroll']) {{ $quest->category?->name ?? 'Квест' }}
@endsection
@section('title', $quest->title)

@section('content')
    <div class="with-sidebar">
        @include('skazanie.partials.quest-sidebar', [
            'categories' => $categories,
            'activeId' => $quest->quest_category_id,
            'allActive' => false,
        ])

        <div class="stack">
            <section class="panel stack" aria-label="Кратко о квесте">
                <dl class="quest-meta">
                    <dt>@include('partials.icon', ['name' => 'users']) НПС</dt>
                    <dd class="text-strong">{{ $quest->npc?->name ?? '—' }}</dd>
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
                        <div><b>Награда:</b> {!! $quest->reward !!}</div>
                    </div>
                @endif
            </section>

            <article class="panel">
                <div class="panel-head">
                    <h2>@include('partials.icon', ['name' => 'scroll']) Прохождение</h2>
                </div>
                <div class="prose">
                    {!! $quest->description !!}
                </div>
            </article>
        </div>
    </div>
@endsection
