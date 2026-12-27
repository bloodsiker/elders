{{-- One page of item tiles (initial render and infinite-scroll fragments). Param: $items --}}
@foreach($items as $item)
    <li>@include('eternum.partials.item-tile', ['item' => $item])</li>
@endforeach
