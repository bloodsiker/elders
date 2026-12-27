{{-- Params: $item (Item), $meta (string|null) — defaults to the item type --}}
<a class="tile" href="{{ route('eternum.item', ['id' => $item->id]) }}" data-rarity="{{ $item->rarity }}">
    @include('partials.thumb', ['src' => $item->imageUrl(), 'alt' => ''])
    <span class="tile-body">
        <span class="tile-name">{{ $item->name }}</span>
        <span class="tile-meta">{{ $meta ?? \App\Support\Eternum::label('item_type', $item->type) }}</span>
    </span>
</a>
