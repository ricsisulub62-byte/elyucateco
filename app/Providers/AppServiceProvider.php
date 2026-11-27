<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $textos = DB::table('textos')
                    ->where('activo', 1)
                    ->get()
                    ->mapWithKeys(fn ($row) => [trim((string) $row->clave) => $row->valor])
                    ->toArray();
            } catch (\Throwable $e) {
                $textos = [];
            }

            $view->with('textos', $textos);
        });
    }
}