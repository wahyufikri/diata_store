<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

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
        if (Auth::check()) {
            $statusHarian = DB::table('laporan_harian_kasir')
                ->where('id_user', Auth::id())
                ->whereDate('tanggal', now())
                ->exists();

            $view->with('statusHarian', $statusHarian);
        }
    });
    }
}
