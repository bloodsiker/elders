<?php

use App\Http\Controllers\Eternum\CatalogController;
use App\Http\Controllers\Eternum\DungeonController;
use App\Http\Controllers\Eternum\HomeController;
use App\Http\Controllers\Eternum\MagicController;
use App\Http\Controllers\Eternum\WorldController;
use App\Http\Middleware\EnsureEternumData;
use Illuminate\Support\Facades\Route;

/*
| «Вечность» (Eternum) — the default game: its home page is the site root "/",
| every other page lives under /eternum. Data comes from `php artisan eternum:import`.
*/

Route::middleware(['web', 'game:eternum'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('eternum.home');
    Route::redirect('eternum', '/', 301);

    Route::prefix('eternum')->name('eternum.')->middleware(EnsureEternumData::class)->group(function () {
        Route::get('monsters', [CatalogController::class, 'monsters'])->name('monsters');
        Route::get('monster/{id}', [CatalogController::class, 'monster'])->whereNumber('id')->name('monster');
        Route::get('items', [CatalogController::class, 'items'])->name('items');
        Route::get('item/{id}', [CatalogController::class, 'item'])->whereNumber('id')->name('item');

        Route::get('maps', [WorldController::class, 'maps'])->name('maps');
        Route::get('map/{id}', [WorldController::class, 'map'])->whereNumber('id')->name('map');
        Route::get('location/{id}', [WorldController::class, 'location'])->whereNumber('id')->name('location');
        Route::get('npcs', [WorldController::class, 'npcs'])->name('npcs');
        Route::get('npc/{id}', [WorldController::class, 'npc'])->whereNumber('id')->name('npc');
        Route::get('quests', [WorldController::class, 'quests'])->name('quests');
        Route::get('quest/{id}', [WorldController::class, 'quest'])->whereNumber('id')->name('quest');

        Route::get('dungeons', [DungeonController::class, 'index'])->name('dungeons');
        Route::get('dungeon/{id}', [DungeonController::class, 'show'])->whereNumber('id')->name('dungeon');

        Route::get('magic', [MagicController::class, 'index'])->name('magic');
        Route::get('spell/{id}', [MagicController::class, 'show'])->whereNumber('id')->name('spell');
        Route::get('effects', [MagicController::class, 'effects'])->name('effects');

        Route::get('search', [WorldController::class, 'search'])->name('search');
    });
});
