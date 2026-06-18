<?php

namespace App\Http\Controllers;

use App\Models\Mou;
use App\Models\Dudi;
use App\Models\KategoriKerjasama;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class MouController extends Controller
{
    public function index()
    {
        $mou = Mou::with('dudi', 'kategoriKerjasama')->get();
        $totalAktif = $mou->where('status_mou', 'Aktif')->count();
        $totalAkanBerakhir = $mou->where('status_mou', 'Akan Berakhir')->count();
        $totalMitra = $mou->pluck('dudi_id')->unique()->count();
        return view('mou.index', compact('mou', 'totalAktif', 'totalAkanBerakhir', 'totalMitra'));
    }

    public function create()
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        return view('mou.create', compact('dudi', 'kategoriKerjasama'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'nomor_mou' => 'required|string|max:255',
                'tanggal_mulai' => 'required|date',
                'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
                'file_pdf' => 'nullable|file|mimes:pdf|max:5120',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $data = $request->only(['dudi_id', 'nomor_mou', 'tanggal_mulai', 'tanggal_berakhir']);

            if ($request->hasFile('file_pdf')) {
                $data['file_pdf'] = $request->file('file_pdf')->store('mou', 'public');
            }

            $mou = Mou::create($data);
            $mou->kategoriKerjasama()->sync($request->kategori_kerjasama);
            ActivityHelper::log('menambahkan', 'mous', $mou->id, 'MoU: ' . $request->nomor_mou);
            return redirect()->route('mou.index')->with('success', 'Data MoU berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Mou $mou)
    {
        try {
            $mou->load('dudi', 'kategoriKerjasama', 'agendaKegiatans', 'serapanLulusans', 'beasiswas');
            return view('mou.show', compact('mou'));
        } catch (\Exception $e) {
            return redirect()->route('mou.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Mou $mou)
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        $selectedIds = $mou->kategoriKerjasama->pluck('id')->toArray();
        return view('mou.edit', compact('mou', 'dudi', 'kategoriKerjasama', 'selectedIds'));
    }

    public function update(Request $request, Mou $mou)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'nomor_mou' => 'required|string|max:255',
                'tanggal_mulai' => 'required|date',
                'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
                'file_pdf' => 'nullable|file|mimes:pdf|max:5120',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $data = $request->only(['dudi_id', 'nomor_mou', 'tanggal_mulai', 'tanggal_berakhir']);

            if ($request->hasFile('file_pdf')) {
                if ($mou->file_pdf) {
                    \Storage::disk('public')->delete($mou->file_pdf);
                }
                $data['file_pdf'] = $request->file('file_pdf')->store('mou', 'public');
            }

            $mou->update($data);
            $mou->kategoriKerjasama()->sync($request->kategori_kerjasama);
            ActivityHelper::log('mengubah', 'mous', $mou->id, 'MoU: ' . $mou->nomor_mou);
            return redirect()->route('mou.index')->with('success', 'Data MoU berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Mou $mou)
    {
        try {
            $nomor = $mou->nomor_mou;
            if ($mou->file_pdf) {
                \Storage::disk('public')->delete($mou->file_pdf);
            }
            $mou->kategoriKerjasama()->detach();
            $mou->delete();
            ActivityHelper::log('menghapus', 'mous', null, 'MoU: ' . $nomor);
            return redirect()->route('mou.index')->with('success', 'Data MoU berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function cetakPdf()
    {
        $dataMou = Mou::with('dudi')->get();

        $pdf = Pdf::loadView('admin.mou.cetak_pdf', compact('dataMou'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Daftar-Data-MoU-' . date('Y-m-d') . '.pdf');
    }

}
