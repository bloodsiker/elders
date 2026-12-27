<?php

namespace App\Models\Eternum;


class Effect extends EternumModel
{
    protected $table = 'eternum_effects';

    /**
     * Normalised stat modifiers: list of ['label', 'value', 'percent'].
     * Source formats: [{"type": "armor", "value": 10, "is_percent": true}] or legacy {"attack": 5}.
     *
     * @return array<int, array{label: string, value: int|float, percent: bool}>
     */
    public function modifiers(): array
    {
        $raw = $this->stat_modifiers ?? [];
        if (! array_is_list($raw)) {
            $raw = collect($raw)->map(fn ($value, $type) => ['type' => $type, 'value' => $value])->values()->all();
        }

        $result = [];
        foreach ($raw as $mod) {
            if (! is_array($mod) || ! isset($mod['type'], $mod['value']) || ! is_numeric($mod['value'])) {
                continue;
            }
            $type = (string) $mod['type'];
            $value = $mod['value'] + 0;
            // "aggression_reduction" lowers monster aggression: show it as a negative change
            if ($type === 'aggression_reduction_percent') {
                $value = -$value;
            }
            $result[] = [
                'label' => \App\Support\Eternum::label('stat', $type),
                'value' => $value,
                'percent' => ! empty($mod['is_percent']) || str_ends_with($type, '_percent'),
            ];
        }

        return $result;
    }

    protected $casts = [
        'is_stackable' => 'boolean',
        'is_dispellable' => 'boolean',
        'stat_modifiers' => 'array',
    ];
}
