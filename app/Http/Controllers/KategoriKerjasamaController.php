<?php

namespace App\Http\Controllers;

use App\Models\KategoriKerjasama;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class KategoriKerjasamaController extends Controller
{
    public function index()
    {
        $kategori = KategoriKerjasama::withCount('mous')->latest()->get();
        $totalMoU = $kategori->sum('mous_count');
        return view('kategori_kerjasama.index', compact('kategori', 'totalMoU'));
    }

    public function create()
    {
        return view('kategori_kerjasama.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:kategori_kerjasamas',
                'deskripsi' => 'nullable|string',
            ]);

            $kategori = KategoriKerjasama::create($request->all());
            ActivityHelper::log('menambahkan', 'kategori_kerjasamas', $kategori->id, 'Kategori: ' . $request->nama);
            return redirect()->route('kategori-kerjasama.index')->with('success', 'Kategori kerjasama berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(KategoriKerjasama $kategoriKerjasama)
    {
        $kategoriKerjasama->loadCount(['mous', 'kurikulums', 'pembelajarans']);
        return view('kategori_kerjasama.show', compact('kategoriKerjasama'));
    }

    public function edit(KategoriKerjasama $kategoriKerjasama)
    {
        return view('kategori_kerjasama.edit', compact('kategoriKerjasama'));
    }

    public function update(Request $request, KategoriKerjasama $kategoriKerjasama)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:kategori_kerjasamas,nama,'.$kategoriKerjasama->id,
                'deskripsi' => 'nullable|string',
            ]);

            $kategoriKerjasama->update($request->all());
            ActivityHelper::log('mengubah', 'kategori_kerjasamas', $kategoriKerjasama->id, 'Kategori: ' . $kategoriKerjasama->nama);
            return redirect()->route('kategori-kerjasama.index')->with('success', 'Kategori kerjasama berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(KategoriKerjasama $kategoriKerjasama)
    {
        try {
            $nama = $kategoriKerjasama->nama;
            $kategoriKerjasama->mous()->detach();
            $kategoriKerjasama->kurikulums()->detach();
            $kategoriKerjasama->pembelajarans()->detach();
            $kategoriKerjasama->delete();
            ActivityHelper::log('menghapus', 'kategori_kerjasamas', null, 'Kategori: ' . $nama);
            return redirect()->route('kategori-kerjasama.index')->with('success', 'Kategori kerjasama berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
