<?php

namespace App\Http\Middleware;

use App\Support\Games;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/**
 * Marks which game the current request belongs to (used by the shared layout:
 * navigation, hero image, breadcrumbs). Usage: ->middleware('game:eternum').
 */
class SetCurrentGame
{
    public function handle(Request $request, Closure $next, string $slug)
    {
        $game = Games::find($slug);
        abort_if($game === null, 404);

        app()->instance('currentGame', $game);
        View::share('currentGame', $game);

        return $next($request);
    }
}
