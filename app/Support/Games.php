<?php

namespace App\Support;

/**
 * Read access to config/games.php.
 */
class Games
{
    /** @return array<string, array> */
    public static function all(): array
    {
        $games = [];
        foreach (config('games.games', []) as $slug => $game) {
            $games[$slug] = ['slug' => $slug] + $game;
        }

        return $games;
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    public static function defaultSlug(): string
    {
        return config('games.default');
    }

    public static function current(): array
    {
        return app()->bound('currentGame') ? app('currentGame') : self::find(self::defaultSlug());
    }

    /** URL of a game's home page (the default game lives on "/"). */
    public static function homeUrl(string $slug): string
    {
        return route($slug . '.home');
    }
}
