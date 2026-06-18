<?php

namespace App\Http\Controllers;

use App\Models\SerapanLulusan;
use App\Models\Dudi;
use App\Models\Mou;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class SerapanLulusanController extends Controller
{
    public function index()
    {
        $serapan = SerapanLulusan::with('dudi', 'mou')->latest()->get();
        $totalAlumni = $serapan->count();
        $totalMitra = $serapan->pluck('dudi_id')->unique()->count();
        return view('serapan_lulusan.index', compact('serapan', 'totalAlumni', 'totalMitra'));
    }

    public function create()
    {
        $dudi = Dudi::orderBy('nama')->get();
        $mou = Mou::with('dudi')->get();
        return view('serapan_lulusan.create', compact('dudi', 'mou'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dudi_id' => 'required|exists:dudis,id',
            'mou_id' => 'nullable|exists:mous,id',
            'nama_alumni' => 'required|string|max:255',
            'jurusan' => 'nullable|string|max:100',
            'tahun_lulus' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'posisi' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $serapan = SerapanLulusan::create($request->all());

            ActivityHelper::log('menambahkan', 'serapan_lulusans', $serapan->id, 'Alumni: ' . $request->nama_alumni);
            return redirect()->route('serapan-lulusan.index')->with('success', 'Data alumni berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(SerapanLulusan $serapanLulusan)
    {
        try {
            $serapanLulusan->load('dudi', 'mou');
            return view('serapan_lulusan.show', compact('serapanLulusan'));
        } catch (\Exception $e) {
            return redirect()->route('serapan-lulusan.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(SerapanLulusan $serapanLulusan)
    {
        $dudi = Dudi::orderBy('nama')->get();
        $mou = Mou::with('dudi')->get();
        return view('serapan_lulusan.edit', compact('serapanLulusan', 'dudi', 'mou'));
    }

    public function update(Request $request, SerapanLulusan $serapanLulusan)
    {
        $request->validate([
            'dudi_id' => 'required|exists:dudis,id',
            'mou_id' => 'nullable|exists:mous,id',
            'nama_alumni' => 'required|string|max:255',
            'jurusan' => 'nullable|string|max:100',
            'tahun_lulus' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'posisi' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $serapanLulusan->update($request->all());

            ActivityHelper::log('mengubah', 'serapan_lulusans', $serapanLulusan->id, 'Alumni: ' . $request->nama_alumni);
            return redirect()->route('serapan-lulusan.index')->with('success', 'Data alumni berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(SerapanLulusan $serapanLulusan)
    {
        try {
            $nama = $serapanLulusan->nama_alumni;
            $serapanLulusan->delete();

            ActivityHelper::log('menghapus', 'serapan_lulusans', null, 'Alumni: ' . $nama);
            return redirect()->route('serapan-lulusan.index')->with('success', 'Data alumni berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
