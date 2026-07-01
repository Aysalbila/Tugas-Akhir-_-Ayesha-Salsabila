<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenance
{
    /**
     * Handle an incoming request.
     * Block non-admin users when maintenance mode is ON.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Schema::hasTable('settings')) {
            $maintenance = Setting::get('maintenance_mode', '0');

            if ($maintenance === '1') {
                // Allow admin (auth guard default) to pass through
                if (Auth::check()) {
                    return $next($request);
                }

                // Block everyone else — show maintenance page
                $appName = Setting::get('app_name', 'Presensi Hub');
                $maintenanceMessage = Setting::get('maintenance_message', 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.');

                return response()->view('maintenance', compact('appName', 'maintenanceMessage'), 503);
            }
        }

        return $next($request);
    }
}
