<?php

namespace App\Models\Eternum;


class BossPhase extends EternumModel
{
    protected $table = 'eternum_boss_phases';

    protected $casts = [
        'stats_modifiers' => 'array',
    ];
}
