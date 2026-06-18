<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Dudi;
use App\Models\Mou;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class BeasiswaController extends Controller
{
    public function index()
    {
        $beasiswa = Beasiswa::with('dudi')->latest()->get();
        $totalAktif = $beasiswa->where('status_beasiswa', 'aktif')->count();
        $mitraTerlibat = $beasiswa->pluck('dudi_id')->unique()->count();
        return view('beasiswa.index', compact('beasiswa', 'totalAktif', 'mitraTerlibat'));
    }

    public function create()
    {
        $dudi = Dudi::orderBy('nama')->get();
        $mou = Mou::with('dudi')->get();
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        return view('beasiswa.create', compact('dudi', 'mou', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mou_id' => 'nullable|exists:mous,id',
            'dudi_id' => 'required|exists:dudis,id',
            'nominal' => 'required|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'status_beasiswa' => 'required|in:aktif,selesai',
        ], [
            'siswa_id.required' => 'Nama siswa wajib dipilih!',
        ]);

        try {
            $siswa = Siswa::findOrFail($request->siswa_id);

            $beasiswa = new Beasiswa();
            $beasiswa->siswa_id = $siswa->id;
            $beasiswa->nama_siswa = $siswa->nama_lengkap;
            $beasiswa->nisn = $siswa->nisn ?? $siswa->nis;
            $beasiswa->dudi_id = $request->dudi_id;
            $beasiswa->mou_id = $request->mou_id;
            $beasiswa->nominal = $request->nominal;
            $beasiswa->tanggal_mulai = $request->tanggal_mulai;
            $beasiswa->tanggal_selesai = $request->tanggal_selesai;
            $beasiswa->deskripsi = $request->deskripsi;
            $beasiswa->status_beasiswa = $request->status_beasiswa;
            $beasiswa->save();

            ActivityHelper::log('menambahkan', 'beasiswas', $beasiswa->id, 'Beasiswa: ' . $siswa->nama_lengkap . ' — Rp' . number_format($request->nominal, 0, ',', '.'));
            return redirect()->route('beasiswa.index')->with('success', 'Data beasiswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Beasiswa $beasiswa)
    {
        try {
            $beasiswa->load('dudi', 'mou');
            return view('beasiswa.show', compact('beasiswa'));
        } catch (\Exception $e) {
            return redirect()->route('beasiswa.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Beasiswa $beasiswa)
    {
        $dudi = Dudi::orderBy('nama')->get();
        $mou = Mou::with('dudi')->get();
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        return view('beasiswa.edit', compact('beasiswa', 'dudi', 'mou', 'siswas'));
    }

    public function update(Request $request, Beasiswa $beasiswa)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mou_id' => 'nullable|exists:mous,id',
            'dudi_id' => 'required|exists:dudis,id',
            'nominal' => 'required|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'status_beasiswa' => 'required|in:aktif,selesai',
        ], [
            'siswa_id.required' => 'Nama siswa wajib dipilih!',
        ]);

        try {
            $siswa = Siswa::findOrFail($request->siswa_id);
            $data = $request->all();
            $data['nama_siswa'] = $siswa->nama_lengkap;
            $data['nisn'] = $siswa->nisn ?? $siswa->nis;
            $beasiswa->update($data);

            ActivityHelper::log('mengubah', 'beasiswas', $beasiswa->id, 'Beasiswa: ' . $siswa->nama_lengkap);
            return redirect()->route('beasiswa.index')->with('success', 'Data beasiswa berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Beasiswa $beasiswa)
    {
        try {
            $nama = $beasiswa->nama_siswa;
            $beasiswa->delete();

            ActivityHelper::log('menghapus', 'beasiswas', null, 'Beasiswa: ' . $nama);
            return redirect()->route('beasiswa.index')->with('success', 'Data beasiswa berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
