{{-- Requirements list (items & spells). Param: $requirements --}}
<dl class="stats">
    @foreach($requirements as $req)
        <div>
            @if($req->type === 'level')
                <dt>Уровень</dt>
            @elseif($req->type === 'skill')
                <dt>Навык «{{ $req->skill?->name ?? '—' }}»</dt>
            @else
                <dt>{{ \App\Support\Eternum::label('stat', $req->stat_key) }}</dt>
            @endif
            <dd>{{ $req->min_value }}</dd>
        </div>
    @endforeach
</dl>
