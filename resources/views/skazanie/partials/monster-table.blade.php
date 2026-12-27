{{--
    Monster stats table.
    Params: $rows (collection of Monster), $parentId (int|null — when null, row's own parent_id is used),
            $currentId (int|null), $caption (string)
--}}
<div class="table-wrap {{ count($rows) > 14 ? 'tall' : '' }}" tabindex="0" role="region" aria-label="{{ $caption }}">
    <table class="data stackable">
        <caption class="visually-hidden">{{ $caption }}</caption>
        <thead>
        <tr>
            <th scope="col">Монстр</th>
            <th scope="col" class="num">Ур.</th>
            <th scope="col" class="num">ХП</th>
            <th scope="col" class="num">Атака</th>
            <th scope="col" class="num">Уворот</th>
            <th scope="col" class="num">Броня</th>
            <th scope="col" class="num">Урон</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rows as $row)
            @php $pid = $parentId ?? $row->parent_id; @endphp
            <tr @class(['is-current' => isset($currentId) && $row->id === $currentId])>
                <th scope="row">
                    @if($pid)
                        <a href="{{ route('skazanie.monster.details', ['id' => $pid, 'child_id' => $row->id]) }}" @if(isset($currentId) && $row->id === $currentId) aria-current="page" @endif>{{ $row->name }}</a>
                    @else
                        {{ $row->name }}
                    @endif
                </th>
                <td class="num" data-label="Уровень">{{ $row->lvl ?? '—' }}</td>
                <td class="num stat-hp" data-label="ХП">{{ $row->hp ?? '—' }}</td>
                <td class="num stat-atk" data-label="Атака">{{ $row->attack ?? '—' }}</td>
                <td class="num" data-label="Уворот">{{ $row->dodge ?? '—' }}</td>
                <td class="num" data-label="Броня">{{ $row->armor ?? '—' }}</td>
                <td class="num nowrap" data-label="Урон">
                    @if($row->min_dmg || $row->max_dmg)
                        {{ $row->min_dmg }}–{{ $row->max_dmg }}
                    @else
                        —
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
