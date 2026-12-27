@extends('layout/base')

@section('eyebrow')
    @include('partials.icon', ['name' => 'emblem']) Справочник клана Elders
@endsection
@section('title', 'Вечность — справочник по игре')
@section('lead', 'Данные справочника загружаются из игры. Загляните чуть позже — а пока можно открыть справочник по «Сказанию».')
@section('hero_meta')
    <a class="btn primary" href="{{ config('games.games.eternum.site_url') }}" target="_blank" rel="noopener">
        @include('partials.icon', ['name' => 'sword']) Играть в «Вечность»
    </a>
    <a class="btn" href="{{ route('skazanie.home') }}">Справочник «Сказания»</a>
@endsection

@section('content')
    <p class="empty">@include('partials.icon', ['name' => 'info']) Справочник «Вечности» обновляется.</p>
@endsection
