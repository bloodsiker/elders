<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * «Вечность» tables are created by `php artisan eternum:import`, not by migrations.
 * Until the first import runs (e.g. right after a fresh deploy) answer 503 instead of crashing.
 */
class EnsureEternumData
{
    public static function ready(): bool
    {
        static $ready;

        return $ready ??= Schema::hasTable('eternum_monsters');
    }

    public function handle(Request $request, Closure $next)
    {
        abort_unless(self::ready(), 503, 'Данные «Вечности» ещё загружаются. Попробуйте чуть позже.');

        return $next($request);
    }
}
