<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengajuanPresensi;
use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    public function index()
    {
        $title = 'Presensi';
        $presensiKaryawan = DB::table('presensi')
            ->where('nik', auth()->guard('karyawan')->user()->nik)
            ->where('tanggal_presensi', date('Y-m-d'))
            ->first();
        $lokasiKantor = LokasiKantor::where('is_used', true)->first();
        return view('dashboard.presensi.index', compact('title', 'presensiKaryawan', 'lokasiKantor'));
    }

    public function store(Request $request)
    {
        $jenisPresensi = $request->jenis;
        $nik = auth()->guard('karyawan')->user()->nik;
        $tglPresensi = date('Y-m-d');
        $jam = date('H:i:s');

        $lokasi = $request->lokasi;
        $folderPath = "public/unggah/presensi/";
        $folderName = $nik . "-" . $tglPresensi . "-" . $jenisPresensi;

        $lokasiKantor = LokasiKantor::where('is_used', true)->first();
        $langtitudeKantor = $lokasiKantor->latitude;
        $longtitudeKantor = $lokasiKantor->longitude;
        $lokasiUser = explode(",", $lokasi);
        $langtitudeUser = $lokasiUser[0];
        $longtitudeUser = $lokasiUser[1];

        $jarak = round($this->validation_radius_presensi($langtitudeKantor, $longtitudeKantor, $langtitudeUser, $longtitudeUser), 2);
        if ($jarak > $lokasiKantor->radius) {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => "Anda berada di luar radius kantor. Jarak Anda " . $jarak . " meter dari kantor",
                'jenis_error' => "radius",
            ]);
        }

        $fileName = "radius-only.png"; // Placeholder since foto_masuk is required by DB


        if ($jenisPresensi == "masuk") {
            $data = [
                "nik" => $nik,
                "tanggal_presensi" => $tglPresensi,
                "jam_masuk" => $jam,
                "foto_masuk" => $fileName,
                "lokasi_masuk" => $lokasi,
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now(),
            ];
            $store = DB::table('presensi')->insert($data);
        } elseif ($jenisPresensi == "keluar") {
            if (session('has_checked_in_this_session')) {
                return response()->json([
                    'status' => 500,
                    'success' => false,
                    'message' => "Anda harus logout dan login kembali untuk melakukan presensi pulang.",
                ]);
            }
            $data = [
                "jam_keluar" => $jam,
                "foto_keluar" => $fileName,
                "lokasi_keluar" => $lokasi,
                "updated_at" => Carbon::now(),
            ];
            $store = DB::table('presensi')
                ->where('nik', auth()->guard('karyawan')->user()->nik)
                ->where('tanggal_presensi', date('Y-m-d'))
                ->update($data);
        }

        if ($store) {
            // Storage::put($file, $imageBase64); // Disabled image upload
            if ($jenisPresensi == "masuk") {
                session(['has_checked_in_this_session' => true]);
            }

        } else {
            return response()->json([
                'status' => 500,
                'success' => false,
                'message' => "Gagal presensi",
            ]);
        }

        return response()->json([
            'status' => 200,
            'data' => $data,
            'success' => true,
            'message' => "Berhasil presensi",
            'jenis_presensi' => $jenisPresensi,
        ]);
    }

    public function validation_radius_presensi($langtitudeKantor, $longtitudeKantor, $langtitudeUser, $longtitudeUser)
    {
        $theta = $longtitudeKantor - $longtitudeUser;
        $hitungKoordinat = (sin(deg2rad($langtitudeKantor)) * sin(deg2rad($langtitudeUser))) + (cos(deg2rad($langtitudeKantor)) * cos(deg2rad($langtitudeUser)) * cos(deg2rad($theta)));
        $hitungKoordinat = max(-1.0, min(1.0, $hitungKoordinat));
        $miles = rad2deg(acos($hitungKoordinat)) * 60 * 1.1515;

        // $feet = $miles * 5280;
        // $yards = $feet / 3;

        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return $meters;
    }

    public function history()
    {
        $title = 'Riwayat Presensi';
        
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = Carbon::now()->subDays($i)->format('Y-m-d');
        }

        $presensi = DB::table("presensi")
            ->where('nik', auth()->guard('karyawan')->user()->nik)
            ->whereIn('tanggal_presensi', $dates)
            ->get()
            ->keyBy('tanggal_presensi');

        $riwayatPresensi = collect();
        foreach ($dates as $date) {
            if ($presensi->has($date)) {
                $riwayatPresensi->push($presensi->get($date));
            } else {
                $riwayatPresensi->push((object)[
                    'tanggal_presensi' => $date,
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                ]);
            }
        }

        return view('dashboard.presensi.history', compact('title', 'riwayatPresensi'));
    }

    public function searchHistory(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $data = DB::table('presensi')
            ->where('nik', auth()->guard('karyawan')->user()->nik)
            ->whereMonth('tanggal_presensi', $bulan)
            ->whereYear('tanggal_presensi', $tahun)
            ->orderBy("tanggal_presensi", "desc")
            ->get();
        return view('dashboard.presensi.search-history', compact('data'));
    }

    public function pengajuanPresensi()
    {
        $title = "Izin Karyawan";
        $user = auth()->guard('karyawan')->user();
        $riwayatPengajuanPresensi = DB::table("pengajuan_presensi")
            ->where('nik', $user->nik)
            ->orderBy("tanggal_pengajuan", "desc")
            ->paginate(10);
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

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

        return view('dashboard.presensi.izin.index', compact('title', 'riwayatPengajuanPresensi', 'bulan', 'sisaCuti'));
    }

    public function pengajuanPresensiCreate()
    {
        $title = "Form Pengajuan Presensi";
        $statusPengajuan = StatusPengajuanPresensi::cases();
        return view('dashboard.presensi.izin.create', compact('title', 'statusPengajuan'));
    }

    public function pengajuanPresensiStore(Request $request)
    {
        $user = auth()->guard('karyawan')->user();
        if (!$user || !Karyawan::where('nik', $user->nik)->exists()) {
            auth()->guard('karyawan')->logout();
            return redirect()->route('login.view')->with('error', 'Sesi anda tidak valid. Silakan login kembali.');
        }

        $nik = $user->nik;
        $tanggal_pengajuan = $request->tanggal_pengajuan;
        $tanggal_selesai = $request->tanggal_selesai ?: $tanggal_pengajuan;
        $status = $request->status;
        $jenis_cuti = $request->jenis_cuti;
        $keterangan = $request->keterangan;

        $tglMulaiValid = Carbon::make($tanggal_pengajuan);
        $tglSelesaiValid = Carbon::make($tanggal_selesai);

        if ($tglSelesaiValid->lt($tglMulaiValid)) {
            return to_route('karyawan.izin')->with("error", "Tanggal selesai tidak boleh kurang dari tanggal mulai.");
        }

        if ($status == 'C') {
            if ($jenis_cuti == 'tahunan') {
                $settingCuti = DB::table('karyawan')->where('nik', $nik)->value('sisa_cuti_tahunan') ?? 12;
                $hariCutiDiambil = DB::table('pengajuan_presensi')
                    ->where('nik', $nik)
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
                
                $hariDiajukan = $tglMulaiValid->diffInDays($tglSelesaiValid) + 1;
                $sisaCuti = $settingCuti - $hariCutiDiambil;

                if ($hariDiajukan > $sisaCuti) {
                    return to_route('karyawan.izin')->with("error", "Sisa kuota cuti tahunan anda tidak mencukupi. Sisa: " . $sisaCuti . " hari.");
                }
            }
        }

        $cekPengajuan = DB::table('pengajuan_presensi')
            ->where('nik', auth()->guard('karyawan')->user()->nik)
            ->whereDate('tanggal_pengajuan', '<=', $tglSelesaiValid->format('Y-m-d'))
            ->whereRaw('COALESCE(tanggal_selesai, tanggal_pengajuan) >= ?', [$tglMulaiValid->format('Y-m-d')])
            ->whereIn('status_approved', ['0', '1'])
            ->first();

        if ($cekPengajuan) {
            $tglAwalStr = Carbon::parse($cekPengajuan->tanggal_pengajuan)->format('d-m-Y');
            $tglAkhirStr = $cekPengajuan->tanggal_selesai ? Carbon::parse($cekPengajuan->tanggal_selesai)->format('d-m-Y') : $tglAwalStr;
            return to_route('karyawan.izin')->with("error", "Terdapat overlap pengajuan. Anda sudah pernah mengajukan Izin/Sakit/Cuti pada rentang {$tglAwalStr} s/d {$tglAkhirStr}.");
        } else {
            $store = DB::table('pengajuan_presensi')->insert([
                'nik' => $nik,
                'tanggal_pengajuan' => $tanggal_pengajuan,
                'tanggal_selesai' => $tanggal_selesai,
                'status' => $status,
                'jenis_cuti' => $jenis_cuti,
                'keterangan' => $keterangan,
                'status_approved' => '0',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if ($store) {
            return to_route('karyawan.izin')->with("success", "Berhasil menambahkan pengajuan");

        } else {
            return to_route('karyawan.izin')->with("error", "Gagal menambahkan pengajuan");
        }
    }

    public function searchPengajuanHistory(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $data = DB::table('pengajuan_presensi')
            ->where('nik', auth()->guard('karyawan')->user()->nik)
            ->whereMonth('tanggal_pengajuan', $bulan)
            ->whereYear('tanggal_pengajuan', $tahun)
            ->orderBy("tanggal_pengajuan", "desc")
            ->get();
        return view('dashboard.presensi.izin.search-history', compact('data'));
    }

    public function monitoringPresensi(Request $request)
    {
        $query = DB::table('presensi as p')
            ->join('karyawan as k', 'p.nik', '=', 'k.nik')
            ->join('departemen as d', 'k.departemen_id', '=', 'd.id')
            ->orderBy('k.nama_lengkap', 'asc')
            ->orderBy('d.kode', 'asc')
            ->select('p.*', 'k.nama_lengkap as nama_karyawan', 'd.nama as nama_departemen');

        if ($request->tanggal_presensi) {
            $query->whereDate('p.tanggal_presensi', $request->tanggal_presensi);
        } else {
            $query->whereDate('p.tanggal_presensi', Carbon::now());
        }

        if ($request->filter_status) {
            $lokasiAktif = LokasiKantor::where('is_used', true)->first();
            $jamMasuk = $lokasiAktif ? substr($lokasiAktif->jam_masuk, 0, 5) : '08:00';
            $jamPulang = $lokasiAktif ? substr($lokasiAktif->jam_pulang, 0, 5) : '17:00';
            $toleransiMasuk = $lokasiAktif ? $lokasiAktif->toleransi_masuk : 0;
            $toleransiPulang = $lokasiAktif ? $lokasiAktif->toleransi_pulang : 0;
            
            $batasMasuk = Carbon::createFromFormat('H:i', $jamMasuk)->addMinutes($toleransiMasuk)->format('H:i:s');
            $batasPulang = Carbon::createFromFormat('H:i', $jamPulang)->subMinutes($toleransiPulang)->format('H:i:s');

            if ($request->filter_status == 'tepat_waktu') {
                $query->where('p.jam_masuk', '<=', $batasMasuk);
            } elseif ($request->filter_status == 'terlambat') {
                $query->where('p.jam_masuk', '>', $batasMasuk);
            } elseif ($request->filter_status == 'pulang_cepat') {
                $query->whereNotNull('p.jam_keluar')->where('p.jam_keluar', '<', $batasPulang);
            }
        }

        $monitoring = $query->paginate(10);

        $lokasiKantor = LokasiKantor::where('is_used', true)->first();

        return view('admin.monitoring-presensi.index', compact('monitoring', 'lokasiKantor'));
    }

    public function viewLokasi(Request $request)
    {
        $tanggal = $request->tanggal_presensi ?? date('Y-m-d');

        if ($request->tipe == "lokasi_masuk") {
            $data = DB::table('presensi')
                ->where('nik', $request->nik)
                ->whereDate('tanggal_presensi', $tanggal)
                ->first('lokasi_masuk');
            return $data;
        } elseif ($request->tipe == "lokasi_keluar") {
            $data = DB::table('presensi')
                ->where('nik', $request->nik)
                ->whereDate('tanggal_presensi', $tanggal)
                ->first('lokasi_keluar');
            return $data;
        }
    }

    public function laporan(Request $request)
    {
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $karyawan = Karyawan::orderBy('nama_lengkap', 'asc')->get();
        return view('admin.laporan.presensi', compact('bulan', 'karyawan'));
    }

    public function laporanPresensiKaryawan(Request $request)
    {
        $title = 'Laporan Presensi Karyawan';
        $bulan = $request->bulan;
        $karyawan = Karyawan::query()
            ->with('departemen')
            ->where('nik', $request->karyawan)
            ->first();

        if (!$karyawan) {
            return redirect()->back()->with('error', 'Data Karyawan belum dipilih atau tidak ditemukan!');
        }
        $riwayatPresensi = DB::table("presensi")
            ->where('nik', $request->karyawan)
            ->whereMonth('tanggal_presensi', Carbon::make($bulan)->format('m'))
            ->whereYear('tanggal_presensi', Carbon::make($bulan)->format('Y'))
            ->orderBy("tanggal_presensi", "asc")
            ->get();

        $namaPerusahaan = $request->nama_perusahaan ?? 'PT ABCD DEFG';
        $tempatCetak = $request->tempat_cetak ?? 'Tenetur Nostrum';
        $tanggalCetak = $request->tanggal_cetak ?? Carbon::now()->format('Y-m-d');
        
        $ttd1Nama = $request->ttd1_nama ?? '';
        $ttd1Jabatan = $request->ttd1_jabatan ?? 'HRD Manager';
        $ttd2Nama = $request->ttd2_nama ?? 'Adipisicing Elit Unde';
        $ttd2Jabatan = $request->ttd2_jabatan ?? 'Direktur';

        $lokasiAktif = LokasiKantor::where('is_used', true)->first();

        $pdf = Pdf::loadView('admin.laporan.pdf.presensi-karyawan', compact(
            'title', 'bulan', 'karyawan', 'riwayatPresensi', 
            'namaPerusahaan', 'tempatCetak', 'tanggalCetak',
            'ttd1Nama', 'ttd1Jabatan', 'ttd2Nama', 'ttd2Jabatan', 'lokasiAktif'
        ));
        return $pdf->stream($title . ' ' . $karyawan->nama_lengkap . '.pdf');
    }

    public function laporanPresensiSemuaKaryawan(Request $request)
    {
        $title = 'Laporan Presensi Semua Karyawan';
        $bulan = $request->bulan;
        $lokasiAktif = LokasiKantor::where('is_used', true)->first();
        $jamMasuk = $lokasiAktif ? substr($lokasiAktif->jam_masuk, 0, 5) : '08:00';
        $jamPulang = $lokasiAktif ? substr($lokasiAktif->jam_pulang, 0, 5) : '17:00';

        $toleransiMasuk = $lokasiAktif ? $lokasiAktif->toleransi_masuk : 0;
        $batasMasuk = Carbon::createFromFormat('H:i', $jamMasuk)->addMinutes($toleransiMasuk)->format('H:i:s');

        $toleransiPulang = $lokasiAktif ? $lokasiAktif->toleransi_pulang : 0;
        $batasPulang = Carbon::createFromFormat('H:i', $jamPulang)->subMinutes($toleransiPulang)->format('H:i:s');

        $riwayatPresensi = DB::table("presensi as p")
            ->join('karyawan as k', 'p.nik', '=', 'k.nik')
            ->join('departemen as d', 'k.departemen_id', '=', 'd.id')
            ->whereMonth('tanggal_presensi', Carbon::make($bulan)->format('m'))
            ->whereYear('tanggal_presensi', Carbon::make($bulan)->format('Y'))
            ->select(
                'p.nik',
                'k.nama_lengkap as nama_karyawan',
                'k.jabatan as jabatan_karyawan',
                'd.nama as nama_departemen'
            )
            ->selectRaw("COUNT(p.nik) as total_kehadiran, SUM(IF (jam_masuk > ?,1,0)) as total_terlambat, SUM(IF (jam_keluar IS NOT NULL AND jam_keluar < ?,1,0)) as total_pulang_cepat", [$batasMasuk, $batasPulang])
            ->groupBy(
                'p.nik',
                'k.nama_lengkap',
                'k.jabatan',
                'd.nama'
            )
            ->orderBy("tanggal_presensi", "asc")
            ->get();

        $namaPerusahaan = $request->nama_perusahaan ?? 'PT ABCD DEFG';
        $tempatCetak = $request->tempat_cetak ?? 'Tenetur Nostrum';
        $tanggalCetak = $request->tanggal_cetak ?? Carbon::now()->format('Y-m-d');

        $ttd1Nama = $request->ttd1_nama ?? '';
        $ttd1Jabatan = $request->ttd1_jabatan ?? 'HRD Manager';
        $ttd2Nama = $request->ttd2_nama ?? 'Adipisicing Elit Unde';
        $ttd2Jabatan = $request->ttd2_jabatan ?? 'Direktur';

        $pdf = Pdf::loadView('admin.laporan.pdf.presensi-semua-karyawan', compact(
            'title', 'bulan', 'riwayatPresensi', 
            'namaPerusahaan', 'tempatCetak', 'tanggalCetak',
            'ttd1Nama', 'ttd1Jabatan', 'ttd2Nama', 'ttd2Jabatan', 'lokasiAktif'
        ));
        return $pdf->stream($title . '.pdf');
    }

    public function indexAdmin(Request $request)
    {
        $title = 'Administrasi Presensi';

        $departemen = Departemen::get();

        $query = DB::table('pengajuan_presensi as p')
            ->join('karyawan as k', 'k.nik', '=', 'p.nik')
            ->join('departemen as d', 'k.departemen_id', '=', 'd.id')
            ->select('p.*', 'k.nama_lengkap as nama_karyawan', 'd.nama as nama_departemen', 'd.id as id_departemen')
            ->orderBy('p.tanggal_pengajuan', 'desc');

        if ($request->tanggal_awal) {
            // Kita parse menggunakan format UK d/m/Y (jika sesuai screenshot) atau biarkan Carbon yang menebak. 
            // Karena screenshotnya menampilkan 01/04/2026 dan ada library js, baiknya gunakan Y-m-d dari request langsung jika Flatpickr yg digunakan.
            $query->whereDate('p.tanggal_pengajuan', '>=', Carbon::parse(str_replace('/', '-', $request->tanggal_awal))->format('Y-m-d'));
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('p.tanggal_pengajuan', '<=', Carbon::parse(str_replace('/', '-', $request->tanggal_akhir))->format('Y-m-d'));
        }

        if ($request->nik) {
            $query->where('k.nik', 'LIKE', '%' . $request->nik . '%');
        }
        if ($request->karyawan) {
            $query->where('k.nama_lengkap', 'LIKE', '%' . $request->karyawan . '%');
        }
        if ($request->departemen) {
            $query->where('d.id', $request->departemen);
        }
        // Tgl awal dan tgl akhir sudah di-handle di atas
        if ($request->status) {
            $query->Where('p.status', $request->status);
        }
        if ($request->status_approved !== null && $request->status_approved !== '') {
            $query->Where('p.status_approved', $request->status_approved);
        }

        $pengajuan = $query->paginate(10);

        return view('admin.monitoring-presensi.administrasi-presensi', compact('title', 'pengajuan', 'departemen'));
    }

    public function persetujuanPresensi(Request $request)
    {
        if ($request->ajuan == "terima") {
            $pengajuan = DB::table('pengajuan_presensi')->where('id', $request->id)->update([
                'status_approved' => 1
            ]);
            if ($pengajuan) {
                return response()->json(['success' => true, 'message' => 'Pengajuan izin/sakit/cuti telah disetujui']);
            } else {
                return response()->json(['success' => false, 'message' => 'Pengajuan izin/sakit/cuti gagal disetujui']);
            }

        } elseif ($request->ajuan == "tolak") {
            $pengajuan = DB::table('pengajuan_presensi')->where('id', $request->id)->update([
                'status_approved' => 2
            ]);
            if ($pengajuan) {
                return response()->json(['success' => true, 'message' => 'Pengajuan izin/sakit/cuti telah ditolak']);
            } else {
                return response()->json(['success' => false, 'message' => 'Pengajuan izin/sakit/cuti gagal ditolak']);
            }

        } elseif ($request->ajuan == "batal") {
            $pengajuan = DB::table('pengajuan_presensi')->where('id', $request->id)->update([
                'status_approved' => 0
            ]);
            if ($pengajuan) {
                return response()->json(['success' => true, 'message' => 'Pengajuan izin/sakit/cuti telah dibatalkan']);
            } else {
                return response()->json(['success' => false, 'message' => 'Pengajuan izin/sakit/cuti gagal dibatalkan']);
            }
        }
    }
}
