{{-- Large map card with cover image. Params: $map (with locations_count) --}}
<a class="map-card" href="{{ route('eternum.map', ['id' => $map->id]) }}">
    <span class="map-cover">
        @if($map->imageUrl())
            <img src="{{ $map->imageUrl() }}" alt="" loading="lazy">
        @else
            @include('partials.icon', ['name' => 'map'])
        @endif
    </span>
    <span class="map-body">
        <strong>{{ $map->name }}</strong>
        @isset($map->locations_count)
            <span class="map-sub">{{ $map->locations_count }} {{ trans_choice('локация|локации|локаций', $map->locations_count, [], 'ru') }}</span>
        @endisset
    </span>
</a>
