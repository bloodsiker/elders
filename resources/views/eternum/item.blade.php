@extends('layout/base')

@php
    use App\Support\Eternum;
    $drops = $item->drops->filter(fn ($d) => $d->monster !== null)->sortBy(fn ($d) => [$d->monster->lvl, $d->monster->name]);
    $contents = $item->contents->filter(fn ($c) => $c->item !== null);
    $containers = $item->containedIn->filter(fn ($c) => $c->parent !== null);
    $rewardQuests = $item->questRewards->pluck('quest')->filter()->unique('id');
    $spells = $item->spellBooks->pluck('spell')->filter();
    $gemStats = collect($item->gem_stats ?? [])->filter(fn ($v) => is_numeric($v) && (int) $v !== 0);
@endphp

@section('breadcrumbs')
    <li><a href="{{ route('eternum.items') }}">Предметы</a></li>
    <li aria-current="page">{{ $item->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'package']) {{ Eternum::label('item_type', $item->type) }}
@endsection
@section('title', $item->name)
@section('hero_meta')
    @if($item->rarity)
        <span class="badge" data-rarity="{{ $item->rarity }}">{{ Eternum::label('rarity', $item->rarity) }}</span>
    @endif
    @if($item->slot)
        <span class="badge is-gold">Слот: {{ Eternum::label('slot', $item->slot) }}</span>
    @endif
    @if($item->is_two_hand)
        <span class="badge">Двуручное</span>
    @endif
    @if($item->element)
        <span class="badge" data-element="{{ $item->element }}">{{ Eternum::label('element', $item->element) }}</span>
    @endif
    @if($item->skill)
        <span class="badge is-info">{{ $item->skill->name }}</span>
    @endif
@endsection

@section('content')
    <div class="stack-lg">
        <div class="split-wide">
            <div class="stack">
                <section class="panel">
                    <div class="detail-head" data-rarity="{{ $item->rarity }}">
                        @include('partials.thumb', ['src' => $item->imageUrl(), 'alt' => $item->name, 'size' => 'xl'])
                        <div class="detail-text">
                            <h2 class="rarity-text" data-rarity="{{ $item->rarity }}">{{ $item->name }}</h2>
                            @if($item->description)
                                <div>{!! \App\Support\Eternum::richText($item->description) !!}</div>
                            @endif
                            <dl class="kv">
                                <dt>Тип</dt><dd>{{ Eternum::label('item_type', $item->type) }}</dd>
                                @if($item->price)<dt>Цена</dt><dd>@include('eternum.partials.money', ['amount' => $item->price])</dd>@endif
                                @if((float) $item->diamond_price > 0)<dt>Цена</dt><dd>{{ (float) $item->diamond_price + 0 }} алмазов</dd>@endif
                                @if($item->count_use)<dt>Использований</dt><dd>{{ $item->count_use }}</dd>@endif
                                <dt>Передача</dt><dd>{{ $item->is_give ? 'можно передать' : 'нельзя передать' }}{{ $item->is_auction_sellable ? ', продаётся на аукционе' : '' }}</dd>
                            </dl>
                        </div>
                    </div>
                </section>

                @if($item->stats->isNotEmpty() || $item->innate_passive_type || $gemStats->isNotEmpty())
                    <section class="panel" aria-labelledby="stats-title">
                        <div class="panel-head">
                            <h2 id="stats-title">@include('partials.icon', ['name' => 'shield']) Характеристики</h2>
                        </div>
                        <dl class="stats">
                            @foreach($item->stats as $stat)
                                <div>
                                    <dt>{{ Eternum::label('stat', $stat->stat_type) }}</dt>
                                    <dd>{{ $stat->value > 0 ? '+' : '' }}{{ $stat->value }}{{ $stat->value_type === 'percent' ? '%' : '' }}</dd>
                                </div>
                            @endforeach
                            @foreach($gemStats as $key => $value)
                                <div><dt>{{ Eternum::label('stat', $key) }} (камень)</dt><dd>+{{ $value }}</dd></div>
                            @endforeach
                            @if($item->innate_passive_type)
                                <div><dt>Врождённое свойство</dt><dd>{{ Eternum::label('passive', $item->innate_passive_type) }}@if($item->innate_passive_value) {{ $item->innate_passive_value }}%@endif</dd></div>
                            @endif
                        </dl>
                    </section>
                @endif

                @if($item->requirements->isNotEmpty())
                    <section class="panel" aria-labelledby="req-title">
                        <div class="panel-head">
                            <h2 id="req-title">@include('partials.icon', ['name' => 'chart']) Требования</h2>
                        </div>
                        @include('eternum.partials.requirements', ['requirements' => $item->requirements])
                    </section>
                @endif

                @if($item->effects->isNotEmpty() || $spells->isNotEmpty())
                    <section class="panel" aria-labelledby="use-title">
                        <div class="panel-head">
                            <h2 id="use-title">@include('partials.icon', ['name' => 'sparkle']) При использовании</h2>
                        </div>
                        <ul class="link-list">
                            @foreach($item->effects as $effect)
                                <li>
                                    <span>{{ Eternum::label('item_effect', $effect->effect_type) }}@if($effect->target) — <a href="{{ route('eternum.item', ['id' => $effect->target->id]) }}">{{ $effect->target->name }}</a>@endif</span>
                                    <span class="muted">
                                        @if($effect->value){{ $effect->value }}{{ $effect->value_type === 'percent' ? '%' : '' }}@endif
                                        @if($effect->duration_seconds) · {{ $effect->duration_seconds }} с @endif
                                    </span>
                                </li>
                            @endforeach
                            @foreach($spells as $spell)
                                <li>
                                    <span>Изучение заклинания <a href="{{ route('eternum.spell', ['id' => $spell->id]) }}">{{ $spell->name }}</a></span>
                                    <span class="muted">ур. {{ $spell->level }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if($contents->isNotEmpty())
                    <section class="panel" aria-labelledby="contents-title">
                        <div class="panel-head">
                            <h2 id="contents-title">@include('partials.icon', ['name' => 'gift']) Содержимое</h2>
                            <span class="count">{{ $contents->count() }}</span>
                        </div>
                        <div class="table-wrap {{ $contents->count() > 14 ? 'tall' : '' }}">
                            <table class="data">
                                <thead><tr><th scope="col">Предмет</th><th scope="col" class="num">Кол-во</th></tr></thead>
                                <tbody>
                                @foreach($contents->sortBy(fn ($c) => $c->item->name) as $c)
                                    <tr>
                                        <th scope="row"><span class="cell-media">@include('partials.thumb', ['src' => $c->item->imageUrl(), 'alt' => ''])<a href="{{ route('eternum.item', ['id' => $c->item->id]) }}" class="rarity-text" data-rarity="{{ $c->item->rarity }}">{{ $c->item->name }}</a></span></th>
                                        <td class="num">{{ $c->min_count == $c->max_count ? $c->min_count : $c->min_count . '–' . $c->max_count }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif
            </div>

            <div class="stack">
                <section class="panel" aria-labelledby="drop-title">
                    <div class="panel-head">
                        <h2 id="drop-title">@include('partials.icon', ['name' => 'skull']) Выпадает с монстров</h2>
                        <span class="count">{{ $drops->count() }}</span>
                    </div>
                    @if($drops->isNotEmpty())
                        <div class="table-wrap {{ $drops->count() > 14 ? 'tall' : '' }}">
                            <table class="data">
                                <thead><tr><th scope="col">Монстр</th><th scope="col" class="num">Кол-во</th></tr></thead>
                                <tbody>
                                @foreach($drops as $drop)
                                    <tr>
                                        <th scope="row">
                                            <span class="cell-media">
                                                @include('partials.thumb', ['src' => $drop->monster->thumbUrl(), 'alt' => ''])
                                                <span><a href="{{ route('eternum.monster', ['id' => $drop->monster->id]) }}">{{ $drop->monster->name }}</a> <span class="muted">ур. {{ $drop->monster->lvl }}</span></span>
                                            </span>
                                        </th>
                                        <td class="num">{{ $drop->min_count == $drop->max_count ? $drop->min_count : $drop->min_count . '–' . $drop->max_count }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Не выпадает с монстров</p>
                    @endif
                </section>

                @if($containers->isNotEmpty())
                    <section class="panel" aria-labelledby="found-title">
                        <div class="panel-head">
                            <h2 id="found-title">@include('partials.icon', ['name' => 'gift']) Можно найти в</h2>
                            <span class="count">{{ $containers->count() }}</span>
                        </div>
                        <ul class="tiles">
                            @foreach($containers as $c)
                                <li>@include('eternum.partials.item-tile', ['item' => $c->parent])</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if($rewardQuests->isNotEmpty() || $questObjectives->isNotEmpty())
                    <section class="panel" aria-labelledby="quest-title">
                        <div class="panel-head">
                            <h2 id="quest-title">@include('partials.icon', ['name' => 'scroll']) Квесты</h2>
                        </div>
                        <ul class="link-list">
                            @foreach($rewardQuests as $quest)
                                <li><a href="{{ route('eternum.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a><span class="badge is-gold">награда</span></li>
                            @endforeach
                            @foreach($questObjectives as $quest)
                                <li><a href="{{ route('eternum.quest', ['id' => $quest->id]) }}">{{ $quest->title }}</a><span class="badge is-info">нужен для квеста</span></li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if($item->upgradeTo || $upgradedFrom->isNotEmpty())
                    <section class="panel" aria-labelledby="upg-title">
                        <div class="panel-head">
                            <h2 id="upg-title">@include('partials.icon', ['name' => 'arrow']) Улучшение</h2>
                        </div>
                        <ul class="tiles">
                            @foreach($upgradedFrom as $from)
                                <li>@include('eternum.partials.item-tile', ['item' => $from, 'meta' => 'улучшается в этот предмет'])</li>
                            @endforeach
                            @if($item->upgradeTo)
                                <li>@include('eternum.partials.item-tile', ['item' => $item->upgradeTo, 'meta' => 'следующая ступень'])</li>
                            @endif
                        </ul>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection
