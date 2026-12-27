@extends('layout/base')

@php use App\Support\Eternum; @endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.magic') }}">Магия</a></li>
    <li aria-current="page">{{ $spell->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'sparkle']) {{ Eternum::label('spell_type', $spell->type) }}
@endsection
@section('title', $spell->name)
@section('hero_meta')
    <span class="badge is-gold">ур. {{ $spell->level }}</span>
    <span class="badge is-info">{{ Eternum::label('target', $spell->target_type) }}</span>
    @if($spell->skill)<span class="badge">{{ $spell->skill->name }}</span>@endif
    @if($spell->is_passive)<span class="badge is-premium">Пассивное</span>@endif
@endsection

@section('content')
    <div class="split-wide">
        <div class="stack">
            <section class="panel">
                <div class="detail-head">
                    @include('partials.thumb', ['src' => $spell->imageUrl(), 'alt' => $spell->name, 'size' => 'xl'])
                    <div class="detail-text">
                        <h2>{{ $spell->name }}</h2>
                        @if($spell->description)<div>{!! \App\Support\Eternum::richText($spell->description) !!}</div>@endif
                    </div>
                </div>
            </section>

            <section class="panel" aria-labelledby="st-title">
                <div class="panel-head">
                    <h2 id="st-title">@include('partials.icon', ['name' => 'chart']) Параметры</h2>
                </div>
                <dl class="stats">
                    <div><dt>Мана</dt><dd>{{ $spell->mana_cost ?: '—' }}</dd></div>
                    @if($spell->max_damage)<div><dt>Урон</dt><dd>{{ $spell->min_damage }}–{{ $spell->max_damage }}</dd></div>@endif
                    @if($spell->base_healing)<div><dt>Лечение</dt><dd>+{{ $spell->base_healing }}</dd></div>@endif
                    @if((float) $spell->power_coefficient)<div><dt>Коэф. силы</dt><dd>×{{ (float) $spell->power_coefficient + 0 }}</dd></div>@endif
                    <div><dt>Перезарядка</dt><dd>{{ $spell->cooldown ? $spell->cooldown . ' х.' : 'нет' }}</dd></div>
                </dl>
            </section>

            @if($spell->requirements->isNotEmpty())
                <section class="panel" aria-labelledby="req-title">
                    <div class="panel-head">
                        <h2 id="req-title">@include('partials.icon', ['name' => 'shield']) Требования</h2>
                    </div>
                    @include('eternum.partials.requirements', ['requirements' => $spell->requirements])
                </section>
            @endif
        </div>

        <div class="stack">
            @if($spell->effects->isNotEmpty())
                <section class="panel" aria-labelledby="eff-title">
                    <div class="panel-head">
                        <h2 id="eff-title">@include('partials.icon', ['name' => 'flame']) Эффекты</h2>
                    </div>
                    <ul class="link-list">
                        @foreach($spell->effects as $se)
                            @continue(!$se->effect)
                            <li>
                                <a href="{{ route('eternum.effects') }}#effect-{{ $se->effect->id }}">{{ $se->effect->name }}</a>
                                <span class="muted">{{ $se->chance }}%@if($se->duration_seconds) · {{ $se->duration_seconds }} с@endif @if((float) $se->power_percent) · сила {{ (float) $se->power_percent + 0 }}%@endif</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($spell->books->isNotEmpty())
                <section class="panel" aria-labelledby="book-title">
                    <div class="panel-head">
                        <h2 id="book-title">@include('partials.icon', ['name' => 'scroll']) Где изучить</h2>
                    </div>
                    <ul class="tiles">
                        @foreach($spell->books as $book)
                            @continue(!$book->item)
                            <li>@include('eternum.partials.item-tile', ['item' => $book->item])</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($spell->upgrades || $upgradedBy->isNotEmpty())
                <section class="panel" aria-labelledby="up-title">
                    <div class="panel-head">
                        <h2 id="up-title">@include('partials.icon', ['name' => 'arrow']) Развитие</h2>
                    </div>
                    <ul class="link-list">
                        @if($spell->upgrades)
                            <li><span>Улучшает: <a href="{{ route('eternum.spell', ['id' => $spell->upgrades->id]) }}">{{ $spell->upgrades->name }}</a></span><span class="muted">ур. {{ $spell->upgrades->level }}</span></li>
                        @endif
                        @foreach($upgradedBy as $u)
                            <li><span>Улучшается до: <a href="{{ route('eternum.spell', ['id' => $u->id]) }}">{{ $u->name }}</a></span><span class="muted">ур. {{ $u->level }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
@endsection
