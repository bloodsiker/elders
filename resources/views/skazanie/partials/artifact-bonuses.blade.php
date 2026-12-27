{{-- Bonus chips for an ItemArtifact. Param: $artifact --}}
@php
    $bonusFields = [
        'hp' => 'Здоровье',
        'armor' => 'Броня',
        'dodge' => 'Уворот',
        'attack' => 'Атака',
        'attack_mag' => 'Маг. атака',
        'mp' => 'Энергия',
        'intellect' => 'Интеллект',
        'mudrost' => 'Мудрость',
        'str' => 'Сила',
        'agility' => 'Ловкость',
    ];
@endphp
<ul class="bonus-list">
    @foreach($bonusFields as $field => $label)
        @if($artifact->{$field})
            <li>{{ $label }} <b>+{{ $artifact->{$field} }}</b></li>
        @endif
    @endforeach
</ul>
