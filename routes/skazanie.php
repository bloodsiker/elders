<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
| «Сказание» (Тэйл) — lives under /skazanie. Data is managed in the admin panel.
*/

Route::middleware(['web', 'game:skazanie'])
    ->prefix('skazanie')
    ->name('skazanie.')
    ->group(function () {
        Route::get('/', [HomeController::class, 'main'])->name('home');
        Route::get('maps', [HomeController::class, 'maps'])->name('maps');
        Route::get('items', [HomeController::class, 'items'])->name('items');
        Route::get('item/{id}', [HomeController::class, 'itemDetails'])->name('item.details');
        Route::get('nps', [HomeController::class, 'nps'])->name('nps');
        Route::get('quests/{slug}', [HomeController::class, 'categoryQuests'])->name('quest.category');
        Route::get('quests', [HomeController::class, 'quests'])->name('quests');
        Route::get('quest/{id}', [HomeController::class, 'quest'])->name('quest');
        Route::get('artifacts', [HomeController::class, 'artifacts'])->name('artifacts');
        Route::get('monsters', [HomeController::class, 'monsters'])->name('monsters');
        Route::get('location/{id}', [HomeController::class, 'location'])->name('location');
        Route::get('monster/{id}/{child_id}', [HomeController::class, 'monsterDetails'])->name('monster.details');
        Route::get('monster/{id}', [HomeController::class, 'monster'])->name('monster');
        Route::get('search', [HomeController::class, 'search'])->name('search');
    });

/*
| Legacy URLs: before multi-game support «Сказание» lived on the site root.
| Keep search-engine positions with permanent redirects to /skazanie/...
*/
Route::get('{legacy}', function (string $legacy) {
    $query = request()->getQueryString();

    return redirect('/skazanie/' . $legacy . ($query ? '?' . $query : ''), 301);
})->where('legacy', '(maps|items|nps|quests|artifacts|monsters|search)(/.*)?|(item|quest|location|monster)/.+');
