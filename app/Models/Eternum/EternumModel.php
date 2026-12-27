<?php

namespace App\Models\Eternum;

use App\Support\Eternum;
use Illuminate\Database\Eloquent\Model;

/**
 * Read-only mirror of «Вечность» reference data (filled by `php artisan eternum:import`).
 */
abstract class EternumModel extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    public function imageUrl(): ?string
    {
        return Eternum::asset($this->image ?? null);
    }

    public function thumbUrl(): ?string
    {
        return Eternum::asset(($this->thumbnail ?? null) ?: ($this->image ?? null));
    }
}
