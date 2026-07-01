<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Setting;
use App\Models\LokasiKantor;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $title = "Dashboard";

        $hariIni = Carbon::now()->format("Y-m-d");
        $user = Auth::guard('karyawan')->user();
        $presensiHariIni = DB::table("presensi")
            ->where('nik', $user->nik)
            ->where('tanggal_presensi', $hariIni)
            ->first();

        $riwayatPresensi = DB::table("presensi")
            ->where('nik', $user->nik)
            // Cara 1 mencari tanggal
            ->whereMonth('tanggal_presensi', date('m'))
            ->whereYear('tanggal_presensi', date('Y'))
            ->orderBy("tanggal_presensi", "desc")
            ->paginate(10);

        $lokasiAktif = LokasiKantor::where('is_used', true)->first();
        $jamMasuk = $lokasiAktif ? substr($lokasiAktif->jam_masuk, 0, 5) : '08:00';

        $rekapPresensi = DB::table("presensi")
            ->selectRaw("COUNT(nik) as jml_kehadiran, SUM(IF (jam_masuk > ?,1,0)) as jml_terlambat", [$jamMasuk])
            ->where('nik', $user->nik)
            // Cara 2 mencari tanggal
            ->whereRaw("MONTH(tanggal_presensi)='" . date('m') . "'")
            ->whereRaw("YEAR(tanggal_presensi)='" . date('Y') . "'")
            ->first();

        $rekapPengajuanPresensi = DB::table("pengajuan_presensi")
            ->selectRaw("SUM(IF (status = 'I', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_izin, 
                         SUM(IF (status = 'S', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_sakit, 
                         SUM(IF (status = 'C', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_cuti")
            ->where('nik', $user->nik)
            ->where('status_approved', 1)
            ->whereRaw("MONTH(tanggal_pengajuan)='" . date('m') . "'")
            ->whereRaw("YEAR(tanggal_pengajuan)='" . date('Y') . "'")
            ->first();

        $leaderboard = DB::table("presensi as p")
            ->join('karyawan as k', 'k.nik', '=', 'p.nik')
            ->where('tanggal_presensi', $hariIni)
            ->orderBy('jam_masuk', 'asc')
            ->paginate(10);

        $hariCutiDiambil = DB::table('pengajuan_presensi')
            ->where('nik', $user->nik)
            ->where('status', 'C')
            ->where('jenis_cuti', 'tahunan')
            ->where('status_approved', 1)
            ->whereYear('tanggal_pengajuan', date('Y'))
            ->get()
            ->sum(function($item) {
                $start = Carbon::parse($item->tanggal_pengajuan);
                $end = $item->tanggal_selesai ? Carbon::parse($item->tanggal_selesai) : $start;
                return $start->diffInDays($end) + 1;
            });
        
        $sisaCuti = ($user->sisa_cuti_tahunan ?? 12) - $hariCutiDiambil;

        return view("dashboard.index", compact("title", "presensiHariIni", "riwayatPresensi", "rekapPresensi", "rekapPengajuanPresensi", "leaderboard", "sisaCuti"));
    }

    public function indexAdmin()
    {
        $title = "Dashboard Admin";

        $hariIni = Carbon::now()->format("Y-m-d");

        $totalKaryawan = Karyawan::count();

        $lokasiAktif = LokasiKantor::where('is_used', true)->first();
        $jamMasuk = $lokasiAktif ? substr($lokasiAktif->jam_masuk, 0, 5) : '08:00';

        $rekapPresensi = DB::table("presensi")
            ->selectRaw("COUNT(nik) as jml_kehadiran, SUM(IF (jam_masuk > ?,1,0)) as jml_terlambat", [$jamMasuk])
            ->where('tanggal_presensi', $hariIni)
            ->first();

        $rekapPengajuanPresensi = DB::table("pengajuan_presensi")
            ->selectRaw("SUM(IF (status = 'I', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_izin, 
                         SUM(IF (status = 'S', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_sakit, 
                         SUM(IF (status = 'C', DATEDIFF(IFNULL(tanggal_selesai, tanggal_pengajuan), tanggal_pengajuan) + 1, 0)) as jml_cuti")
            ->where('status_approved', 1)
            ->whereDate('tanggal_pengajuan', '<=', $hariIni)
            ->whereRaw('COALESCE(tanggal_selesai, tanggal_pengajuan) >= ?', [$hariIni])
            ->first();

        $pengajuanPending = DB::table('pengajuan_presensi')
            ->join('karyawan', 'karyawan.nik', '=', 'pengajuan_presensi.nik')
            ->select('pengajuan_presensi.*', 'karyawan.nama_lengkap', 'karyawan.jabatan')
            ->where('status_approved', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view("admin.dashboard", compact("title", "totalKaryawan", "rekapPresensi", "rekapPengajuanPresensi", "pengajuanPending"));
    }
}
