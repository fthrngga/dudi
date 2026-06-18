<?php

namespace App\Http\Controllers;

use App\Models\Kurikulum;
use App\Models\Dudi;
use App\Models\KategoriKerjasama;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class KurikulumController extends Controller
{
    public function index()
    {
        $kurikulum = Kurikulum::with('dudi', 'kategoriKerjasama')->get();
        $totalMitra = $kurikulum->pluck('dudi_id')->unique()->count();
        return view('kurikulum.index', compact('kurikulum', 'totalMitra'));
    }

    public function create()
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        return view('kurikulum.create', compact('dudi', 'kategoriKerjasama'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'judul_kegiatan' => 'required|string|max:255',
                'tanggal' => 'required|date',
                'deskripsi' => 'nullable|string',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $kurikulum = Kurikulum::create($request->only(['dudi_id', 'judul_kegiatan', 'deskripsi', 'tanggal']));
            $kurikulum->kategoriKerjasama()->attach($request->kategori_kerjasama);
            ActivityHelper::log('menambahkan', 'kurikulums', $kurikulum->id, 'Kurikulum: ' . $request->judul_kegiatan);
            return redirect()->route('kurikulum.index')->with('success', 'Data kurikulum berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Kurikulum $kurikulum)
    {
        try {
            $kurikulum->load('dudi', 'kategoriKerjasama');
            return view('kurikulum.show', compact('kurikulum'));
        } catch (\Exception $e) {
            return redirect()->route('kurikulum.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Kurikulum $kurikulum)
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        $selectedIds = $kurikulum->kategoriKerjasama->pluck('id')->toArray();
        return view('kurikulum.edit', compact('kurikulum', 'dudi', 'kategoriKerjasama', 'selectedIds'));
    }

    public function update(Request $request, Kurikulum $kurikulum)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'judul_kegiatan' => 'required|string|max:255',
                'tanggal' => 'required|date',
                'deskripsi' => 'nullable|string',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $kurikulum->update($request->only(['dudi_id', 'judul_kegiatan', 'deskripsi', 'tanggal']));
            $kurikulum->kategoriKerjasama()->sync($request->kategori_kerjasama);
            ActivityHelper::log('mengubah', 'kurikulums', $kurikulum->id, 'Kurikulum: ' . $kurikulum->judul_kegiatan);
            return redirect()->route('kurikulum.index')->with('success', 'Data kurikulum berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Kurikulum $kurikulum)
    {
        try {
            $judul = $kurikulum->judul_kegiatan;
            $kurikulum->kategoriKerjasama()->detach();
            $kurikulum->delete();
            ActivityHelper::log('menghapus', 'kurikulums', null, 'Kurikulum: ' . $judul);
            return redirect()->route('kurikulum.index')->with('success', 'Data kurikulum berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
