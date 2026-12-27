{{-- Params: $monster (Monster), $meta (string|null), $bossMark (bool, default true) --}}
<a class="tile" href="{{ route('eternum.monster', ['id' => $monster->id]) }}">
    @include('partials.thumb', ['src' => $monster->thumbUrl(), 'alt' => ''])
    <span class="tile-body">
        <span class="tile-name">{{ $monster->name }}</span>
        <span class="tile-meta">
            @if(isset($meta)){{ $meta }}@else ур. {{ $monster->lvl }}@if($monster->monster_type) · {{ \App\Support\Eternum::label('monster_type', $monster->monster_type) }}@endif @endif
        </span>
    </span>
    @if($monster->is_boss && ($bossMark ?? true))
        <span class="tile-end badge is-boss" title="Босс">@include('partials.icon', ['name' => 'crown'])</span>
    @endif
</a>
