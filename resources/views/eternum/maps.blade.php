@extends('layout/base')

@section('breadcrumbs')
    <li aria-current="page">Карты</li>
@endsection
@section('eyebrow')
    @include('partials.icon', ['name' => 'map']) Атлас
@endsection
@section('title', 'Карты мира')
@section('lead', 'Города, леса, подземелья и острова «Вечности». Откройте карту, чтобы увидеть её локации, монстров и НПС.')
@section('hero_meta')
    <span class="badge is-gold">{{ $maps->count() }} карт</span>
    <span class="badge">{{ number_format($maps->sum('locations_count'), 0, ',', ' ') }} локаций</span>
@endsection

@section('content')
    <div class="stack-lg">
        @foreach($roots as $root)
            <section class="stack" aria-labelledby="map-group-{{ $root->id }}">
                <h2 class="section-title" id="map-group-{{ $root->id }}">{{ $root->name }}</h2>
                <ul class="card-grid">
                    @foreach(collect([$root])->merge($childrenByParent[$root->id] ?? []) as $map)
                        <li>@include('eternum.partials.map-card', ['map' => $map])</li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
@endsection
