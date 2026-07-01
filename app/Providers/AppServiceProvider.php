<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\LokasiKantor;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Set Default Locale
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        // Share app settings globally to all views
        if (Schema::hasTable('settings')) {
            View::share('appName', Setting::get('app_name', 'Presensi Hub'));
            View::share('appLogo', Setting::get('app_logo'));
            View::share('appFavicon', Setting::get('app_favicon'));
            View::share('maintenanceMode', Setting::get('maintenance_mode', '0'));
            View::share('appTheme', Setting::get('app_theme', 'light'));
        }

        if (Schema::hasTable('lokasi_kantor')) {
            $activeLokasi = LokasiKantor::where('is_used', true)->first();
            View::share('jamMasuk', $activeLokasi ? substr($activeLokasi->jam_masuk, 0, 5) : '08:00');
            View::share('jamPulang', $activeLokasi ? substr($activeLokasi->jam_pulang, 0, 5) : '17:00');
        }
    }
}
