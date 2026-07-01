<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $title = 'Pengaturan Aplikasi';
        $appName = Setting::get('app_name', 'Presensi Hub');
        $appLogo = Setting::get('app_logo');
        $appFavicon = Setting::get('app_favicon');
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        $maintenanceMessage = Setting::get('maintenance_message', 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.');
        $appTheme = Setting::get('app_theme', 'light');
        $kuotaCuti = Setting::get('kuota_cuti', '12');

        return view('admin.setting.index', compact(
            'title', 'appName', 'appLogo', 'appFavicon',
            'maintenanceMode', 'maintenanceMessage',
            'appTheme', 'kuotaCuti'
        ));
    }

    public function update(Request $request)
    {
        $formType = $request->input('form_type', 'umum');

        if ($formType === 'umum') {
            $request->validate([
                'app_name' => 'required|string|max:100',
                'app_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
                'app_favicon' => 'nullable|image|mimes:png,ico,jpg,jpeg,svg|max:1024',
                'kuota_cuti' => 'nullable|integer|min:0|max:365',
            ]);

            Setting::set('app_name', $request->app_name);
            
            if ($request->has('kuota_cuti')) {
                Setting::set('kuota_cuti', $request->kuota_cuti);
            }

            if ($request->hasFile('app_logo')) {
                $oldLogo = Setting::get('app_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
                $logoPath = $request->file('app_logo')->store('unggah/setting', 'public');
                Setting::set('app_logo', $logoPath);
            }

            if ($request->hasFile('app_favicon')) {
                $oldFavicon = Setting::get('app_favicon');
                if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                    Storage::disk('public')->delete($oldFavicon);
                }
                $faviconPath = $request->file('app_favicon')->store('unggah/setting', 'public');
                Setting::set('app_favicon', $faviconPath);
            }
            
            return redirect()->route('admin.setting')->with('success', 'Pengaturan Umum berhasil diperbarui');
        } 
        
        elseif ($formType === 'tema') {
            $request->validate([
                'app_theme' => 'nullable|string|max:50',
            ]);

            if ($request->has('app_theme')) {
                Setting::set('app_theme', $request->app_theme);
            }
            return redirect()->route('admin.setting')->with('success', 'Tema Aplikasi berhasil diperbarui');
        } 
        
        elseif ($formType === 'maintenance') {
            $request->validate([
                'maintenance_message' => 'nullable|string|max:500',
            ]);

            Setting::set('maintenance_mode', $request->has('maintenance_mode') ? '1' : '0');
            Setting::set('maintenance_message', $request->maintenance_message ?? 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.');
            
            return redirect()->route('admin.setting')->with('success', 'Pengaturan Pemeliharaan berhasil diperbarui');
        }

        return redirect()->route('admin.setting');
    }

    public function backupDatabase()
    {
        try {
            $database = config('database.connections.mysql.database');
            $tablesRaw = DB::select('SHOW TABLES');
            $tableKey = "Tables_in_{$database}";
            $tables = array_map(fn($t) => $t->$tableKey, $tablesRaw);
            $sql = "-- Database Backup\n";
            $sql .= "-- Generated: " . Carbon::now()->format('Y-m-d H:i:s') . "\n";
            $sql .= "-- Application: " . Setting::get('app_name', 'Presensi Hub') . "\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                // Get CREATE TABLE statement
                $createTable = DB::select("SHOW CREATE TABLE `{$table}`");
                $sql .= "-- ----------------------------\n";
                $sql .= "-- Table structure for {$table}\n";
                $sql .= "-- ----------------------------\n";
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $createColumn = 'Create Table';
                $sql .= $createTable[0]->$createColumn . ";\n\n";

                // Get table data
                $rows = DB::table($table)->get();
                if ($rows->count() > 0) {
                    $sql .= "-- ----------------------------\n";
                    $sql .= "-- Records of {$table}\n";
                    $sql .= "-- ----------------------------\n";

                    foreach ($rows as $row) {
                        $values = collect((array) $row)->map(function ($value) {
                            if (is_null($value)) {
                                return 'NULL';
                            }
                            return "'" . addslashes($value) . "'";
                        })->implode(', ');

                        $columns = collect(array_keys((array) $row))->map(function ($col) {
                            return "`{$col}`";
                        })->implode(', ');

                        $sql .= "INSERT INTO `{$table}` ({$columns}) VALUES ({$values});\n";
                    }
                    $sql .= "\n";
                }
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $filename = 'backup_' . config('database.connections.mysql.database', 'database') . '_' . Carbon::now()->format('Y-m-d_His') . '.sql';

            return response($sql)
                ->header('Content-Type', 'application/sql')
                ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");

        } catch (\Exception $e) {
            return redirect()->route('admin.setting')->with('error', 'Gagal melakukan backup: ' . $e->getMessage());
        }
    }
}
