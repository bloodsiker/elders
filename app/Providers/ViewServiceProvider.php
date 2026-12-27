<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Admin template (Rubick) composers. They are expensive (Faker data on every render),
        // so they must not run for the public game reference views and their partials.
        $composers = [
            \App\Http\View\Composers\MenuComposer::class,
            \App\Http\View\Composers\FakerComposer::class,
            \App\Http\View\Composers\DarkModeComposer::class,
            \App\Http\View\Composers\LoggedInUserComposer::class,
        ];

        View::composer('*', function ($view) use ($composers) {
            if ($this->isPublicView($view->getName())) {
                return;
            }
            foreach ($composers as $composer) {
                app($composer)->compose($view);
            }
        });
    }

    private function isPublicView(string $name): bool
    {
        $name = str_replace('/', '.', $name);

        return str_starts_with($name, 'eternum.')
            || str_starts_with($name, 'skazanie.')
            || str_starts_with($name, 'partials.')
            || in_array($name, ['layout.base', 'layout.header', 'layout.footer'], true);
    }
}
