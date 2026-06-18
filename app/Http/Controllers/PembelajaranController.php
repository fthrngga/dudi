<?php

namespace App\Http\Controllers;

use App\Models\Pembelajaran;
use App\Models\Dudi;
use App\Models\KategoriKerjasama;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class PembelajaranController extends Controller
{
    public function index()
    {
        $pembelajaran = Pembelajaran::with('dudi', 'kategoriKerjasama')->get();
        $totalMitra = $pembelajaran->pluck('dudi_id')->unique()->count();
        $totalJam = $pembelajaran->sum('jam_pelajaran');
        return view('pembelajaran.index', compact('pembelajaran', 'totalMitra', 'totalJam'));
    }

    public function create()
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        return view('pembelajaran.create', compact('dudi', 'kategoriKerjasama'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'materi' => 'required|string|max:255',
                'instruktur' => 'nullable|string|max:255',
                'jam_pelajaran' => 'nullable|integer|min:0',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $pembelajaran = Pembelajaran::create($request->only(['dudi_id', 'materi', 'instruktur', 'jam_pelajaran']));
            $pembelajaran->kategoriKerjasama()->sync($request->kategori_kerjasama);
            ActivityHelper::log('menambahkan', 'pembelajarans', $pembelajaran->id, 'Pembelajaran: ' . $request->materi);
            return redirect()->route('pembelajaran.index')->with('success', 'Data pembelajaran berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Pembelajaran $pembelajaran)
    {
        try {
            $pembelajaran->load('dudi', 'kategoriKerjasama');
            return view('pembelajaran.show', compact('pembelajaran'));
        } catch (\Exception $e) {
            return redirect()->route('pembelajaran.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Pembelajaran $pembelajaran)
    {
        $dudi = Dudi::all();
        $kategoriKerjasama = KategoriKerjasama::all();
        $selectedIds = $pembelajaran->kategoriKerjasama->pluck('id')->toArray();
        return view('pembelajaran.edit', compact('pembelajaran', 'dudi', 'kategoriKerjasama', 'selectedIds'));
    }

    public function update(Request $request, Pembelajaran $pembelajaran)
    {
        try {
            $request->validate([
                'dudi_id' => 'required|exists:dudis,id',
                'materi' => 'required|string|max:255',
                'instruktur' => 'nullable|string|max:255',
                'jam_pelajaran' => 'nullable|integer|min:0',
                'kategori_kerjasama' => 'required|array|min:1',
                'kategori_kerjasama.*' => 'exists:kategori_kerjasamas,id',
            ]);

            $pembelajaran->update($request->only(['dudi_id', 'materi', 'instruktur', 'jam_pelajaran']));
            $pembelajaran->kategoriKerjasama()->sync($request->kategori_kerjasama);
            ActivityHelper::log('mengubah', 'pembelajarans', $pembelajaran->id, 'Pembelajaran: ' . $pembelajaran->materi);
            return redirect()->route('pembelajaran.index')->with('success', 'Data pembelajaran berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Pembelajaran $pembelajaran)
    {
        try {
            $materi = $pembelajaran->materi;
            $pembelajaran->kategoriKerjasama()->detach();
            $pembelajaran->delete();
            ActivityHelper::log('menghapus', 'pembelajarans', null, 'Pembelajaran: ' . $materi);
            return redirect()->route('pembelajaran.index')->with('success', 'Data pembelajaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

}
