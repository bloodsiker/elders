@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">НПС</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'users']) Персонажи
@endsection
@section('title', 'НПС')
@section('lead', 'Неигровые персонажи мира Тэйл и локации, где их можно встретить.')
@section('hero_meta')
    <span class="badge is-gold">{{ $nps->count() }} персонажей</span>
@endsection

@section('content')
    <div class="panel stack" data-filter>
        <div class="toolbar">
            <div class="search-field">
                @include('partials.icon', ['name' => 'search'])
                <label for="npc-search" class="visually-hidden">Найти НПС или локацию</label>
                <input type="search" id="npc-search" data-filter-input placeholder="Имя или локация… (нажмите /)" autocomplete="off">
            </div>
            <span class="count">Найдено: <span data-filter-count>{{ $nps->count() }}</span></span>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Список НПС">
            <table class="data stackable">
                <caption class="visually-hidden">Список НПС</caption>
                <thead>
                <tr>
                    <th scope="col">Имя</th>
                    <th scope="col">Номер / где ходит</th>
                    <th scope="col">Локации</th>
                </tr>
                </thead>
                <tbody>
                @foreach($nps as $npc)
                    <tr data-filter-item data-name="{{ $npc->name }} {{ $npc->locations->pluck('name')->implode(' ') }}">
                        <th scope="row" class="text-strong">{{ $npc->name }}</th>
                        <td data-label="Номер" class="muted">{{ $npc->location_number }}</td>
                        <td data-label="Локации">
                            @forelse($npc->locations as $location)
                                <a href="{{ route('skazanie.location', ['id' => $location->id]) }}">{{ $location->name }}</a>@if(!$loop->last), @endif
                            @empty
                                <span class="muted">—</span>
                            @endforelse
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <p class="filter-empty" data-filter-empty hidden>Никого не нашли.</p>
    </div>
@endsection
