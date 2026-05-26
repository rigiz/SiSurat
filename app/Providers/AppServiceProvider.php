<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Carbon::setLocale('id');

        // Share badge surat masuk baru ke semua view
        View::composer('layouts.app', function ($view) {
            $suratMasukBaru = 0;
            if (auth()->check()) {
                $suratMasukBaru = SuratMasuk::where('status', 'baru')->count();
            }
            $view->with('suratMasukBaru', $suratMasukBaru);
        });
    }
}
