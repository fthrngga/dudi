<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Mou;
use App\Models\Pkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DudiDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:perusahaan');
    }

    public function index()
    {
        $user = Auth::user();
        $dudis = $user->dudis;

        if ($dudis->isEmpty()) {
            return view('perusahaan.dudi-dashboard', [
                'dudis' => collect(),
                'dudi' => null,
                'totalMouAktif' => 0,
                'totalMou' => 0,
                'mouList' => collect(),
                'totalPkl' => 0,
                'pklAktif' => 0,
                'pklList' => collect(),
                'pklPerJurusan' => [],
                'sisaKuota' => 0,
            ])->with('error', 'Profil perusahaan belum terhubung. Hubungi admin.');
        }

        $dudiId = session('perusahaan_dudi_id', $dudis->first()->id);
        $dudi = $dudis->firstWhere('id', $dudiId) ?? $dudis->first();

        session(['perusahaan_dudi_id' => $dudi->id]);

        return $this->renderDashboard($dudi, $dudis);
    }

    public function show(Dudi $dudi)
    {
        $user = Auth::user();

        if (!$user->dudis->contains($dudi->id)) {
            return redirect()->route('perusahaan.dashboard.dudi')
                ->with('error', 'Anda tidak memiliki akses ke perusahaan ini.');
        }

        session(['perusahaan_dudi_id' => $dudi->id]);

        return $this->renderDashboard($dudi, $user->dudis);
    }

    private function renderDashboard($dudi, $dudis)
    {
        $totalMou = Mou::where('dudi_id', $dudi->id)->count();
        $mouList = Mou::where('dudi_id', $dudi->id)
            ->orderBy('tanggal_mulai', 'desc')
            ->take(5)
            ->get();

        $totalMouAktif = Mou::where('dudi_id', $dudi->id)
            ->where('tanggal_berakhir', '>=', now())
            ->count();

        $totalPkl = Pkl::where('dudi_id', $dudi->id)->count();
        $pklAktif = Pkl::where('dudi_id', $dudi->id)
            ->where('status', 'aktif')
            ->count();

        $pklList = Pkl::where('dudi_id', $dudi->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $pklPerJurusan = Pkl::where('dudi_id', $dudi->id)
            ->whereNotNull('jurusan')
            ->selectRaw('jurusan, COUNT(*) as total')
            ->groupBy('jurusan')
            ->pluck('total', 'jurusan')
            ->toArray();

        $sisaKuota = max(0, ($dudi->kuota_pkl ?? 0) - ($dudi->terisi_pkl ?? 0));

        return view('perusahaan.dudi-dashboard', compact(
            'dudi', 'dudis',
            'totalMouAktif', 'totalMou', 'mouList',
            'totalPkl', 'pklAktif', 'pklList', 'pklPerJurusan', 'sisaKuota'
        ));
    }
}
