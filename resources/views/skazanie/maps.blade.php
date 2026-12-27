@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">Карты</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'map']) Атлас
@endsection
@section('title', 'Карты мира Тэйл')
@section('lead', 'Все области и подземелья мира. Нажмите на локацию, чтобы увидеть её монстров, предметы и НПС.')
@section('hero_meta')
    <span class="badge is-gold">{{ $locations->count() }} областей</span>
@endsection

@section('content')
    <ul class="region-grid tree">
        @foreach($locations as $region)
            <li class="region">
                <div class="tree-row">
                    <a class="tree-link" href="{{ route('skazanie.location', ['id' => $region->id]) }}">{{ $region->name }}</a>
                    @if($region->link)
                        <a class="map-link" href="{{ $region->link }}" target="_blank" rel="noopener" aria-label="Карта: {{ $region->name }}">Карта @include('partials.icon', ['name' => 'external'])</a>
                    @endif
                </div>
                @if($region->children->count())
                    <ul>
                        @include('skazanie.partials.location-tree', ['locations' => $region->children])
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
@endsection
