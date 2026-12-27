{{-- Location in lists is shown by its number (names repeat inside a map). Params: $location, $meta (string|null) --}}
<a class="tile" href="{{ route('eternum.location', ['id' => $location->id]) }}" title="{{ $location->name }}">
    <span class="initial">@include('partials.icon', ['name' => 'pin'])</span>
    <span class="tile-body">
        <span class="tile-name">{{ $location->number() }}</span>
        @if(!empty($meta))<span class="tile-meta">{{ $meta }}</span>@endif
    </span>
</a>
