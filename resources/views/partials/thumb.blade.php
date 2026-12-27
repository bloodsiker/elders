{{-- Image with a placeholder when the file is missing. Params: $src, $alt = '', $size = '' (lg|xl) --}}
<span class="thumb {{ $size ?? '' }}">
    @if(!empty($src))
        <img src="{{ asset($src) }}" alt="{{ $alt ?? '' }}" loading="lazy" decoding="async">
    @else
        @include('partials.icon', ['name' => 'image'])
    @endif
</span>
