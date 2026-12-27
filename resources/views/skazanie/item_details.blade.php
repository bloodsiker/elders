@extends('layout/base')

@php
    $typeLabels = [
        'resource' => 'Ресурс',
        'weapon'   => 'Оружие',
        'armor'    => 'Броня',
        'artifact' => 'Артефакт',
        'ring'     => 'Кольцо',
        'necklace' => 'Ожерелье',
        'quest'    => 'Квестовый предмет',
        'key'      => 'Ключ',
    ];
    $typeLabel = $item->itemArtifact ? 'Артефакт' : ($typeLabels[$item->type] ?? 'Предмет');
    $equipment = $item->itemEquipment;
    $artifact = $item->itemArtifact;
    $skillName = $equipment?->skill?->name;
    $compareSkills = ['Оружие режущее/рассекающее', 'Стегающее оружие'];
    $showCompare = $equipment && in_array($skillName, $compareSkills, true);
    $showLvlColumn = $skillName === 'Оружие режущее/рассекающее';
@endphp

@section('breadcrumbs')
    <li><a href="{{ route($artifact ? 'skazanie.artifacts' : 'skazanie.items') }}">{{ $artifact ? 'Артефакты' : 'Предметы' }}</a></li>
    <li aria-current="page">{{ $item->name }}</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => $artifact ? 'gem' : ($equipment ? 'sword' : 'package')]) {{ $typeLabel }}
@endsection
@section('title', $item->name)
@section('hero_meta')
    @if($artifact?->lvl)
        <span class="badge {{ $artifact->premium ? 'is-premium' : 'is-gold' }}">ур. {{ $artifact->lvl }}</span>
    @endif
    @if($artifact?->premium)
        <span class="badge is-premium">Премиум</span>
    @endif
    @if($equipment?->type_string)
        <span class="badge is-gold">{{ $equipment->type_string }}</span>
    @endif
    @if($skillName)
        <span class="badge is-info">{{ $skillName }}</span>
    @endif
@endsection

@section('content')
    <div class="stack-lg">
        <div class="split-wide">
            {{-- Left: identity & stats --}}
            <div class="stack">
                <section class="panel">
                    <div class="detail-head">
                        @include('partials.thumb', ['src' => $item->image, 'alt' => $item->name, 'size' => 'xl'])
                        <div class="detail-text">
                            <h2>{{ $item->name }}</h2>
                            @if($item->description)
                                <p>{{ $item->description }}</p>
                            @else
                                <p class="muted">{{ $typeLabel }}</p>
                            @endif
                        </div>
                    </div>
                </section>

                @if($equipment)
                    <section class="panel" aria-labelledby="eq-title">
                        <div class="panel-head">
                            <h2 id="eq-title">@include('partials.icon', ['name' => 'shield']) Характеристики</h2>
                        </div>
                        <div class="stack">
                            <dl class="stats">
                                <div><dt>Базовый урон</dt><dd>{{ $equipment->min_attack }}–{{ $equipment->max_attack }}</dd></div>
                                @if($equipment->armor)<div><dt>Броня</dt><dd>{{ $equipment->armor }}</dd></div>@endif
                                @if($equipment->attack_mag)<div><dt>Маг. атака</dt><dd>{{ $equipment->attack_mag }}</dd></div>@endif
                                @if($equipment->dodge)<div><dt>Уворот</dt><dd>{{ $equipment->dodge }}</dd></div>@endif
                                @if($equipment->intellect)<div><dt>Интеллект</dt><dd>{{ $equipment->intellect }}</dd></div>@endif
                                @if($equipment->mudrost)<div><dt>Мудрость</dt><dd>{{ $equipment->mudrost }}</dd></div>@endif
                                <div><dt>Вес</dt><dd>{{ $equipment->weight }} кг</dd></div>
                                @if($equipment->two_hand)<div><dt>Хват</dt><dd>Двуручное</dd></div>@endif
                            </dl>

                            @if($equipment->minReq())
                                <h3>Требования</h3>
                                <dl class="stats">
                                    @if($equipment->min_str)<div><dt>Сила</dt><dd>{{ $equipment->min_str }}</dd></div>@endif
                                    @if($equipment->min_agility)<div><dt>Ловкость</dt><dd>{{ $equipment->min_agility }}</dd></div>@endif
                                    @if($equipment->min_intellect)<div><dt>Интеллект</dt><dd>{{ $equipment->min_intellect }}</dd></div>@endif
                                    @if($equipment->min_mudrost)<div><dt>Мудрость</dt><dd>{{ $equipment->min_mudrost }}</dd></div>@endif
                                    @if($equipment->skill_lvl)<div><dt>Навык «{{ $skillName }}»</dt><dd>{{ $equipment->skill_lvl }}</dd></div>@endif
                                </dl>
                            @endif
                        </div>
                    </section>
                @endif

                @if($artifact)
                    <section class="panel {{ $artifact->premium ? 'is-premium' : '' }}" aria-labelledby="art-title">
                        <div class="panel-head">
                            <h2 id="art-title">@include('partials.icon', ['name' => 'sparkle']) Бонусы</h2>
                        </div>
                        @php
                            $bonusFields = ['lvl' => 'Мин. уровень', 'hp' => 'Здоровье', 'armor' => 'Броня', 'dodge' => 'Уворот', 'attack' => 'Атака', 'attack_mag' => 'Маг. атака', 'mp' => 'Энергия', 'intellect' => 'Интеллект', 'mudrost' => 'Мудрость', 'str' => 'Сила', 'agility' => 'Ловкость'];
                        @endphp
                        <dl class="stats">
                            @foreach($bonusFields as $field => $label)
                                @if($artifact->{$field})
                                    <div><dt>{{ $label }}</dt><dd>{{ $field === 'lvl' ? '' : '+' }}{{ $artifact->{$field} }}</dd></div>
                                @endif
                            @endforeach
                        </dl>
                    </section>
                @endif

                @if($item->items->count())
                    <section class="panel" aria-labelledby="contains-title">
                        <div class="panel-head">
                            <h2 id="contains-title">@include('partials.icon', ['name' => 'package']) Может содержать</h2>
                            <span class="count">{{ $item->items->count() }}</span>
                        </div>
                        <ul class="tiles">
                            @foreach($item->items as $relationItem)
                                <li>
                                    <a class="tile" href="{{ route('skazanie.item.details', ['id' => $relationItem->id]) }}">
                                        @include('partials.thumb', ['src' => $relationItem->image, 'alt' => ''])
                                        <span class="tile-body">
                                            <span class="tile-name">{{ $relationItem->name }}</span>
                                            @if($relationItem->pivot->quantity)<span class="tile-meta">× {{ $relationItem->pivot->quantity }}</span>@endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            {{-- Right: where to get it --}}
            <div class="stack">
                <section class="panel" aria-labelledby="loc-title">
                    <div class="panel-head">
                        <h2 id="loc-title">@include('partials.icon', ['name' => 'pin']) Где встречается</h2>
                        <span class="count">{{ $item->locations->count() }}</span>
                    </div>
                    @if($item->locations->count())
                        <ul class="link-list">
                            @foreach($item->locations as $location)
                                <li>
                                    <span>
                                        <a href="{{ route('skazanie.location', ['id' => $location->id]) }}">{{ $location->name }}</a>
                                        @if($location->pivot->number_location)<span class="muted">[{{ $location->pivot->number_location }}]</span>@endif
                                    </span>
                                    @if($location->link)
                                        <a class="map-link" href="{{ $location->link }}" target="_blank" rel="noopener">Карта @include('partials.icon', ['name' => 'external'])</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Нет информации</p>
                    @endif
                </section>

                <section class="panel" aria-labelledby="drop-title">
                    <div class="panel-head">
                        <h2 id="drop-title">@include('partials.icon', ['name' => 'skull']) Дроп с монстров</h2>
                        <span class="count">{{ $item->monsters->count() }}</span>
                    </div>
                    @if($item->monsters->count())
                        <div class="table-wrap">
                            <table class="data">
                                <caption class="visually-hidden">Монстры, с которых выпадает {{ $item->name }}</caption>
                                <thead>
                                <tr>
                                    <th scope="col">Монстр</th>
                                    <th scope="col" class="num">Количество</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($item->monsters as $itemMonster)
                                    <tr>
                                        <th scope="row"><a href="{{ route('skazanie.monster', ['id' => $itemMonster->id]) }}">{{ $itemMonster->name }}</a></th>
                                        <td class="num nowrap">{{ $itemMonster->pivot->quantity ?: '—' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="empty">@include('partials.icon', ['name' => 'info']) Не выпадает с монстров</p>
                    @endif
                </section>

                @if($item->parent_items->count())
                    <section class="panel" aria-labelledby="found-title">
                        <div class="panel-head">
                            <h2 id="found-title">@include('partials.icon', ['name' => 'gift']) Можно найти в</h2>
                            <span class="count">{{ $item->parent_items->count() }}</span>
                        </div>
                        <ul class="tiles">
                            @foreach($item->parent_items as $parentItem)
                                @if($parentItem->item)
                                    <li>
                                        <a class="tile" href="{{ route('skazanie.item.details', ['id' => $parentItem->item->id]) }}">
                                            @include('partials.thumb', ['src' => $parentItem->item->image, 'alt' => ''])
                                            <span class="tile-body"><span class="tile-name">{{ $parentItem->item->name }}</span></span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>

        @if($showCompare)
            <section class="panel" aria-labelledby="compare-title">
                <div class="panel-head">
                    <h2 id="compare-title">@include('partials.icon', ['name' => 'sword']) {{ $skillName }}: сравнение</h2>
                    <span class="count">{{ count($revelationItems) }}</span>
                </div>
                <div class="table-wrap" tabindex="0" role="region" aria-label="Сравнение: {{ $skillName }}">
                    <table class="data stackable">
                        <caption class="visually-hidden">Сравнение предметов навыка {{ $skillName }}</caption>
                        <thead>
                        <tr>
                            <th scope="col">Название</th>
                            <th scope="col" class="num">Урон</th>
                            <th scope="col" class="num">Средний урон</th>
                            <th scope="col" class="center">Двуручное</th>
                            <th scope="col" class="num">Вес</th>
                            @if($showLvlColumn)<th scope="col" class="num">Уровень</th>@endif
                            <th scope="col" class="num">Сила</th>
                            <th scope="col" class="num">Ловкость</th>
                            <th scope="col" class="num">Навык</th>
                            <th scope="col" class="num">Цена</th>
                            <th scope="col">Где купить</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($revelationItems as $eq)
                            <tr @class(['is-current' => $eq->item->id === $item->id])>
                                <th scope="row"><a href="{{ route('skazanie.item.details', ['id' => $eq->item->id]) }}" @if($eq->item->id === $item->id) aria-current="page" @endif>{{ $eq->item->name }}</a></th>
                                <td class="num nowrap" data-label="Урон">{{ $eq->min_attack }}–{{ $eq->max_attack }}</td>
                                <td class="num stat-atk" data-label="Средний урон">
                                    @if($eq->two_hand)
                                        {{ ($eq->min_attack + $eq->max_attack) / 2 }}
                                    @else
                                        {{ $eq->min_attack + $eq->max_attack }}
                                    @endif
                                </td>
                                <td class="center" data-label="Двуручное">{{ $eq->two_hand ? '✓' : '—' }}</td>
                                <td class="num nowrap" data-label="Вес">{{ $eq->weight }} кг</td>
                                @if($showLvlColumn)<td class="num" data-label="Уровень">{{ $eq->min_lvl ?: '—' }}</td>@endif
                                <td class="num" data-label="Сила">{{ $eq->min_str ?: '—' }}</td>
                                <td class="num" data-label="Ловкость">{{ $eq->min_agility ?: '—' }}</td>
                                <td class="num" data-label="Навык">{{ $eq->skill_lvl ?: '—' }}</td>
                                <td class="num nowrap" data-label="Цена">{{ $eq->price ? number_format($eq->price, 2, ',', ' ') : '—' }}</td>
                                <td data-label="Где купить">
                                    @forelse($eq->item->locations as $itemLocation)
                                        <a href="{{ route('skazanie.location', ['id' => $itemLocation->id]) }}">{{ $itemLocation->name }}</a>@if($itemLocation->pivot->number_location) <span class="muted">[{{ $itemLocation->pivot->number_location }}]</span>@endif @if(!$loop->last), @endif
                                    @empty
                                        <span class="muted">—</span>
                                    @endforelse
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection
