<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('created_at', 'desc')->get();
        $totalSiswa = $siswa->count();
        $totalAktif = $siswa->where('status_pkl', 'aktif')->count();
        $totalBelum = $siswa->where('status_pkl', 'belum')->count();
        $totalSelesai = $siswa->where('status_pkl', 'selesai')->count();
        return view('siswa.index', compact('siswa', 'totalSiswa', 'totalAktif', 'totalBelum', 'totalSelesai'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        return view('siswa.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:20|unique:siswas,nisn',
            'nis' => 'nullable|string|max:20|unique:siswas,nis',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
        ]);

        try {
            $data = $request->all();
            $data['status_pkl'] = 'belum';

            $siswa = Siswa::create($data);

            ActivityHelper::log('menambahkan', 'siswas', $siswa->id, 'Siswa: ' . $request->nama_lengkap . ' (NISN: ' . $request->nisn . ')');
            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        return view('siswa.edit', compact('siswa', 'siswas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn' => 'required|string|max:20|unique:siswas,nisn,' . $siswa->id,
            'nis' => 'nullable|string|max:20|unique:siswas,nis,' . $siswa->id,
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
        ]);

        try {
            $siswa->update($request->all());

            ActivityHelper::log('mengubah', 'siswas', $siswa->id, 'Siswa: ' . $siswa->nama_lengkap);
            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Siswa $siswa)
    {
        try {
            $nama = $siswa->nama_lengkap;
            $siswa->delete();

            ActivityHelper::log('menghapus', 'siswas', null, 'Siswa: ' . $nama);
            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
