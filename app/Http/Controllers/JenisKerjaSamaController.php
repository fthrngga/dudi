<?php

namespace App\Http\Controllers;

use App\Models\JenisKerjaSama;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class JenisKerjaSamaController extends Controller
{
    public function index()
    {
        $jenisKerjaSamas = JenisKerjaSama::all();
        $totalAktif = $jenisKerjaSamas->where('status', 'aktif')->count();
        return view('jenis_kerja_sama.index', compact('jenisKerjaSamas', 'totalAktif'));
    }

    public function create()
    {
        return view('jenis_kerja_sama.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            $jenis = JenisKerjaSama::create($request->all());
            ActivityHelper::log('menambahkan', 'jenis_kerja_samas', $jenis->id, 'Jenis Kerja Sama: ' . $request->nama);
            return redirect()->route('jenis-kerja-sama.index')->with('success', 'Jenis kerja sama berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(JenisKerjaSama $jenisKerjaSama)
    {
        return view('jenis_kerja_sama.edit', compact('jenisKerjaSama'));
    }

    public function update(Request $request, JenisKerjaSama $jenisKerjaSama)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            $jenisKerjaSama->update($request->all());
            ActivityHelper::log('mengubah', 'jenis_kerja_samas', $jenisKerjaSama->id, 'Jenis Kerja Sama: ' . $jenisKerjaSama->nama);
            return redirect()->route('jenis-kerja-sama.index')->with('success', 'Jenis kerja sama berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(JenisKerjaSama $jenisKerjaSama)
    {
        try {
            $nama = $jenisKerjaSama->nama;
            $jenisKerjaSama->delete();
            ActivityHelper::log('menghapus', 'jenis_kerja_samas', null, 'Jenis Kerja Sama: ' . $nama);
            return redirect()->route('jenis-kerja-sama.index')->with('success', 'Jenis kerja sama berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
