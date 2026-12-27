{{-- Recursive location tree. Param: $locations --}}
@foreach($locations as $location)
    <li>
        <div class="tree-row">
            <a class="tree-link" href="{{ route('skazanie.location', ['id' => $location->id]) }}">{{ $location->name }}</a>
            @if($location->link)
                <a class="map-link" href="{{ $location->link }}" target="_blank" rel="noopener" aria-label="Карта: {{ $location->name }}">Карта @include('partials.icon', ['name' => 'external'])</a>
            @endif
        </div>
        @if($location->children->count())
            <ul>
                @include('skazanie.partials.location-tree', ['locations' => $location->children])
            </ul>
        @endif
    </li>
@endforeach
