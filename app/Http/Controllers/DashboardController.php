<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Mou;
use App\Models\Pkl;
use App\Models\Pembelajaran;
use App\Models\ActivityLog;
use App\Models\KategoriKerjasama;
use App\Models\Kurikulum;
use App\Models\Beasiswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
        $totalDudi = Dudi::count();
        $totalMou = Mou::count();
        $mouAkanBerakhir = Mou::where('tanggal_berakhir', '<=', now()->addDays(30))->count();
        $totalPkl = Pkl::count();
        $recentDudi = Dudi::latest()->take(5)->get();
        $mouSegeraBerakhir = Mou::with('dudi')
            ->where('tanggal_berakhir', '>=', now())
            ->where('tanggal_berakhir', '<=', now()->addDays(30))
            ->orderBy('tanggal_berakhir')
            ->take(5)
            ->get();

        $pklPerJurusan = Pkl::select('jurusan', DB::raw('count(*) as total'))
            ->whereNotNull('jurusan')
            ->groupBy('jurusan')
            ->pluck('total', 'jurusan')
            ->toArray();

        $jurusanLabels = ['TKJ', 'Farmasi', 'AKL', 'OTKP', 'BDP'];
        $jurusanData = [];
        foreach ($jurusanLabels as $j) {
            $jurusanData[$j] = $pklPerJurusan[$j] ?? 0;
        }

        $dudiPerJenis = Dudi::selectRaw("COALESCE(NULLIF(TRIM(jenis), ''), 'Lainnya') as jenis_label, COUNT(*) as total")
            ->groupBy(DB::raw("COALESCE(NULLIF(TRIM(jenis), ''), 'Lainnya')"))
            ->pluck('total', 'jenis_label')
            ->toArray();

        $totalPembelajaran = Pembelajaran::count();
        $totalJamPelajaran = Pembelajaran::sum('jam_pelajaran');
        $totalInstruktur = Pembelajaran::whereNotNull('instruktur')->distinct('instruktur')->count('instruktur');
        $totalMitraPembelajaran = Pembelajaran::distinct('dudi_id')->count('dudi_id');

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        $dudiJenisList = Dudi::whereNotNull('jenis')
            ->select('jenis')
            ->distinct()
            ->pluck('jenis')
            ->toArray();

        $kategoriStats = KategoriKerjasama::withCount(['mous', 'kurikulums', 'pembelajarans'])->get();

        $totalKurikulum = Kurikulum::count();
        $totalMitraKurikulum = Kurikulum::distinct('dudi_id')->count('dudi_id');
        $recentKurikulum = Kurikulum::with('dudi')->latest()->take(5)->get();

        $totalDanaBeasiswa = Beasiswa::sum('nominal');

        return view('dashboard.index', compact(
            'totalDudi', 'totalMou', 'mouAkanBerakhir', 'totalPkl',
            'recentDudi', 'mouSegeraBerakhir', 'jurusanData',
            'dudiPerJenis',
            'totalPembelajaran', 'totalJamPelajaran', 'totalInstruktur', 'totalMitraPembelajaran',
            'recentActivities', 'dudiJenisList', 'kategoriStats',
            'totalKurikulum', 'totalMitraKurikulum', 'recentKurikulum',
            'totalDanaBeasiswa'
        ));
        } catch (\Exception $e) {
            $totalDudi = 0;
            $totalMou = 0;
            $mouAkanBerakhir = 0;
            $totalPkl = 0;
            $recentDudi = collect();
            $mouSegeraBerakhir = collect();
            $jurusanData = ['TKJ' => 0, 'Farmasi' => 0, 'AKL' => 0, 'OTKP' => 0, 'BDP' => 0];
            $dudiPerJenis = [];
            $totalPembelajaran = 0;
            $totalJamPelajaran = 0;
            $totalInstruktur = 0;
            $totalMitraPembelajaran = 0;
            $recentActivities = collect();
            $dudiJenisList = [];
            $kategoriStats = collect();
            $totalKurikulum = 0;
            $totalMitraKurikulum = 0;
            $recentKurikulum = collect();
            $totalDanaBeasiswa = 0;

            return view('dashboard.index', compact(
                'totalDudi', 'totalMou', 'mouAkanBerakhir', 'totalPkl',
                'recentDudi', 'mouSegeraBerakhir', 'jurusanData',
                'dudiPerJenis',
                'totalPembelajaran', 'totalJamPelajaran', 'totalInstruktur', 'totalMitraPembelajaran',
                'recentActivities', 'dudiJenisList', 'kategoriStats',
                'totalKurikulum', 'totalMitraKurikulum', 'recentKurikulum',
                'totalDanaBeasiswa'
            ))->with('error', 'Gagal memuat dashboard: ' . $e->getMessage());
        }
    }
}
