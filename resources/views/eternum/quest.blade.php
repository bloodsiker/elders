@extends('layout/base')

@php use App\Support\Eternum; @endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.quests') }}">Квесты</a></li>
    <li aria-current="page">{{ $quest->title }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'scroll']) {{ Eternum::label('quest_type_one', $quest->type) }} квест
@endsection
@section('title', $quest->title)
@section('hero_meta')
    @if($quest->reset_period)
        <span class="badge is-info">@include('partials.icon', ['name' => 'clock']) Сброс: {{ $quest->reset_period >= 3600 ? round($quest->reset_period / 3600) . ' ч' : round($quest->reset_period / 60) . ' мин' }}</span>
    @endif
@endsection

@section('content')
    <div class="split-wide reverse">
        <div class="stack">
            @if($quest->description)
                <article class="panel">
                    <div class="panel-head">
                        <h2>@include('partials.icon', ['name' => 'scroll']) Описание</h2>
                    </div>
                    <div class="prose">{!! Eternum::richText($quest->description) !!}</div>
                </article>
            @endif

            @if($quest->objectives->isNotEmpty())
                <section class="panel" aria-labelledby="obj-title">
                    <div class="panel-head">
                        <h2 id="obj-title">@include('partials.icon', ['name' => 'compass']) Цели</h2>
                    </div>
                    <ul class="link-list">
                        @foreach($quest->objectives as $o)
                            <li>
                                <span>
                                    <b>{{ Eternum::label('objective', $o->type) }}:</b>
                                    @forelse($targets[$o->id] ?? [] as $t)
                                        @php
                                            $url = match ($o->target_type) {
                                                'monster' => route('eternum.monster', ['id' => $t->id]),
                                                'item' => route('eternum.item', ['id' => $t->id]),
                                                'npc' => route('eternum.npc', ['id' => $t->id]),
                                                'location' => route('eternum.location', ['id' => $t->id]),
                                                default => null,
                                            };
                                        @endphp
                                        <a href="{{ $url }}">{{ $t->name }}</a>@if(!$loop->last), @endif
                                    @empty
                                        @if($o->item)<a href="{{ route('eternum.item', ['id' => $o->item->id]) }}">{{ $o->item->name }}</a>@else{{ $o->description ?: '—' }}@endif
                                    @endforelse
                                    @if($o->item && $o->target_type === 'monster') → <a href="{{ route('eternum.item', ['id' => $o->item->id]) }}">{{ $o->item->name }}</a>@endif
                                    @if($o->map) <span class="muted">({{ $o->map->name }})</span>@endif
                                </span>
                                <span class="muted nowrap">
                                    @if($o->required_amount > 1)× {{ $o->required_amount }}@endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($quest->stages->isNotEmpty())
                <section class="panel" aria-labelledby="st-title">
                    <div class="panel-head">
                        <h2 id="st-title">@include('partials.icon', ['name' => 'layers']) Этапы</h2>
                    </div>
                    <ol class="timeline">
                        @foreach($quest->stages as $stage)
                            <li>
                                <div class="phase-head">
                                    <strong>{{ $loop->iteration }}. {{ $stage->title ?: 'Этап' }}</strong>
                                    @if($stage->wait_duration_seconds)<span class="badge">@include('partials.icon', ['name' => 'clock']) {{ round($stage->wait_duration_seconds / 60) }} мин</span>@endif
                                    @if($stage->completeNpc)<span class="badge is-info">{{ $stage->completeNpc->name }}</span>@endif
                                </div>
                                @if($stage->description)<div>{!! \App\Support\Eternum::richText($stage->description) !!}</div>@endif
                                @if($stage->grantItem)<p class="muted">Выдаётся: <a href="{{ route('eternum.item', ['id' => $stage->grantItem->id]) }}">{{ $stage->grantItem->name }}</a>@if($stage->grant_amount > 1) ×{{ $stage->grant_amount }}@endif</p>@endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif
        </div>

        <div class="stack">
            <section class="panel stack" aria-label="Кратко о квесте">
                <dl class="quest-meta">
                    @if($quest->startNpc)
                        <dt>@include('partials.icon', ['name' => 'users']) Выдаёт</dt>
                        <dd><a href="{{ route('eternum.npc', ['id' => $quest->startNpc->id]) }}">{{ $quest->startNpc->name }}</a>@if($quest->startNpc->location && !$quest->startNpc->hide_location) <span class="muted">· {{ $quest->startNpc->location->name }}</span>@endif</dd>
                    @endif
                    @if($quest->completeNpc && $quest->completeNpc->id !== $quest->startNpc?->id)
                        <dt>@include('partials.icon', ['name' => 'users']) Сдать</dt>
                        <dd><a href="{{ route('eternum.npc', ['id' => $quest->completeNpc->id]) }}">{{ $quest->completeNpc->name }}</a></dd>
                    @endif
                    @if($quest->after)
                        <dt>@include('partials.icon', ['name' => 'arrow']) После</dt>
                        <dd><a href="{{ route('eternum.quest', ['id' => $quest->after->id]) }}">{{ $quest->after->title }}</a></dd>
                    @endif
                    @if($quest->parent)
                        <dt>@include('partials.icon', ['name' => 'layers']) Цепочка</dt>
                        <dd><a href="{{ route('eternum.quest', ['id' => $quest->parent->id]) }}">{{ $quest->parent->title }}</a></dd>
                    @endif
                </dl>
            </section>

            <section class="panel" aria-labelledby="rew-title">
                <div class="panel-head">
                    <h2 id="rew-title">@include('partials.icon', ['name' => 'gift']) Награда</h2>
                </div>
                @if($quest->rewards->isNotEmpty())
                    <ul class="link-list">
                        @foreach($quest->rewards as $r)
                            <li>
                                <span>
                                    @if($r->type === 'item' && $r->item)
                                        <a href="{{ route('eternum.item', ['id' => $r->item->id]) }}" class="rarity-text" data-rarity="{{ $r->item->rarity }}">{{ $r->item->name }}</a>
                                    @elseif($r->type === 'location_access' && $r->location)
                                        Доступ: <a href="{{ route('eternum.location', ['id' => $r->location->id]) }}">{{ $r->location->name }}</a>
                                    @else
                                        {{ Eternum::label('reward', $r->type) }}
                                    @endif
                                </span>
                                @if($r->type === 'money')<b>@include('eternum.partials.money', ['amount' => $r->amount])</b>@elseif($r->amount)<b>{{ number_format($r->amount, 0, ',', ' ') }}</b>@endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty">@include('partials.icon', ['name' => 'info']) Без награды</p>
                @endif
            </section>

            @if($next->isNotEmpty())
                <section class="panel" aria-labelledby="next-title">
                    <div class="panel-head">
                        <h2 id="next-title">@include('partials.icon', ['name' => 'arrow']) Дальше по цепочке</h2>
                    </div>
                    <ul class="link-list">
                        @foreach($next as $n)
                            <li><a href="{{ route('eternum.quest', ['id' => $n->id]) }}">{{ $n->title }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
@endsection
