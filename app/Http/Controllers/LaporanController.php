<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dudi;
use App\Models\Mou;
use App\Models\Pkl;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman utama Cetak Laporan dengan 4 kartu laporan.
     */
    public function index()
    {
        try {
            $jenisPerusahaan = Dudi::select('jenis')
                ->distinct()
                ->whereNotNull('jenis')
                ->orderBy('jenis')
                ->pluck('jenis');

            $tahunAjaran = Pkl::select('tahun_ajaran')
                ->whereNotNull('tahun_ajaran')
                ->distinct()
                ->orderBy('tahun_ajaran', 'desc')
                ->pluck('tahun_ajaran');

            return view('laporan.index', compact('jenisPerusahaan', 'tahunAjaran'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal memuat laporan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan pratinjau cetak laporan berdasarkan jenis.
     */
    public function cetak(Request $request, $jenis)
    {
        try {
            switch ($jenis) {
                case 'mitra':
                    return $this->cetakMitra($request);
                case 'mou':
                    return $this->cetakMou($request);
                case 'pkl':
                    return $this->cetakPkl($request);
                case 'statistik':
                    return $this->cetakStatistik($request);
                default:
                    abort(404);
            }
        } catch (\Exception $e) {
            return redirect()->route('laporan.index')->with('error', 'Gagal mencetak laporan: ' . $e->getMessage());
        }
    }

    /**
     * Mengunduh laporan dalam bentuk PDF.
     */
    public function unduhPdf(Request $request, $jenis)
    {
        try {
            switch ($jenis) {
                case 'mitra':
                    return $this->unduhPdfMitra($request);
                case 'mou':
                    return $this->unduhPdfMou($request);
                case 'pkl':
                    return $this->unduhPdfPkl($request);
                case 'statistik':
                    return $this->unduhPdfStatistik($request);
                default:
                    abort(404);
            }
        } catch (\Exception $e) {
            return redirect()->route('laporan.index')->with('error', 'Gagal mengunduh PDF: ' . $e->getMessage());
        }
    }

    // =============================================
    //  CETAK (PRATINJAU)
    // =============================================

    private function cetakMitra(Request $request)
    {
        $query = Dudi::query();

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('nama')->get();
        $judul = 'Laporan Daftar Mitra DUDI';

        return view('laporan.cetak-mitra', compact('data', 'judul'));
    }

    private function cetakMou(Request $request)
    {
        $query = Mou::with('dudi')->orderBy('tanggal_mulai', 'desc');
        $allMou = $query->get();

        // Filter status MoU (virtual attribute, filter di PHP)
        if ($request->filled('status_mou')) {
            $allMou = $allMou->filter(function ($m) use ($request) {
                return $m->status_mou === $request->status_mou;
            });
        }

        $data = $allMou;
        $judul = 'Laporan Kerja Sama / MoU';

        return view('laporan.cetak-mou', compact('data', 'judul'));
    }

    private function cetakPkl(Request $request)
    {
        $query = Pkl::with('dudi');

        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $data = $query->orderBy('tanggal_mulai', 'desc')->get();
        $judul = 'Laporan Kuota Tempat PKL';

        return view('laporan.cetak-pkl', compact('data', 'judul'));
    }

    private function cetakStatistik(Request $request)
    {
        $totalDudi = Dudi::count();
        $totalDudiAktif = Dudi::where('status', 'aktif')->count();
        $totalMou = Mou::count();
        $totalPkl = Pkl::count();
        $totalPklAktif = Pkl::where('status', 'aktif')->count();
        $totalSiswa = Pkl::distinct('nama_siswa')->count('nama_siswa');

        // Sebaran jurusan
        $jurusanDist = Pkl::selectRaw('jurusan, COUNT(*) as total')
            ->whereNotNull('jurusan')
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        // Sebaran jenis perusahaan
        $jenisDist = Dudi::selectRaw('jenis, COUNT(*) as total')
            ->whereNotNull('jenis')
            ->groupBy('jenis')
            ->orderBy('total', 'desc')
            ->get();

        $judul = 'Laporan Ringkasan Statistik';

        return view('laporan.cetak-statistik', compact(
            'totalDudi', 'totalDudiAktif', 'totalMou',
            'totalPkl', 'totalPklAktif', 'totalSiswa',
            'jurusanDist', 'jenisDist', 'judul'
        ));
    }

    // =============================================
    //  UNDUH PDF
    // =============================================

    private function unduhPdfMitra(Request $request)
    {
        $query = Dudi::query();

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('nama')->get();

        $pdf = Pdf::loadView('laporan.cetak-mitra', [
            'data'  => $data,
            'judul' => 'Laporan Daftar Mitra DUDI',
        ])->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Daftar_Mitra_DUDI.pdf');
    }

    private function unduhPdfMou(Request $request)
    {
        $query = Mou::with('dudi')->orderBy('tanggal_mulai', 'desc');
        $allMou = $query->get();

        if ($request->filled('status_mou')) {
            $allMou = $allMou->filter(function ($m) use ($request) {
                return $m->status_mou === $request->status_mou;
            });
        }

        $data = $allMou;

        $pdf = Pdf::loadView('laporan.cetak-mou', [
            'data'  => $data,
            'judul' => 'Laporan Kerja Sama / MoU',
        ])->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Kerja_Sama_MoU.pdf');
    }

    private function unduhPdfPkl(Request $request)
    {
        $query = Pkl::with('dudi');

        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $data = $query->orderBy('tanggal_mulai', 'desc')->get();

        $pdf = Pdf::loadView('laporan.cetak-pkl', [
            'data'  => $data,
            'judul' => 'Laporan Kuota Tempat PKL',
        ])->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Kuota_Tempat_PKL.pdf');
    }

    private function unduhPdfStatistik(Request $request)
    {
        $totalDudi = Dudi::count();
        $totalDudiAktif = Dudi::where('status', 'aktif')->count();
        $totalMou = Mou::count();
        $totalPkl = Pkl::count();
        $totalPklAktif = Pkl::where('status', 'aktif')->count();
        $totalSiswa = Pkl::distinct('nama_siswa')->count('nama_siswa');

        $jurusanDist = Pkl::selectRaw('jurusan, COUNT(*) as total')
            ->whereNotNull('jurusan')
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        $jenisDist = Dudi::selectRaw('jenis, COUNT(*) as total')
            ->whereNotNull('jenis')
            ->groupBy('jenis')
            ->orderBy('total', 'desc')
            ->get();

        $pdf = Pdf::loadView('laporan.cetak-statistik', compact(
            'totalDudi', 'totalDudiAktif', 'totalMou',
            'totalPkl', 'totalPklAktif', 'totalSiswa',
            'jurusanDist', 'jenisDist'
        ) + ['judul' => 'Laporan Ringkasan Statistik'])->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Ringkasan_Statistik.pdf');
    }
}
