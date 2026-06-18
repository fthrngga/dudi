<?php

namespace App\Http\Controllers;

use App\Models\Pkl;
use App\Models\Dudi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;
use Barryvdh\DomPDF\Facade\Pdf;

class PklController extends Controller
{
    public function index()
    {
        $pkl = Pkl::with('dudi')->get();
        $totalAktif = $pkl->where('status', 'aktif')->count();
        $totalSelesai = $pkl->where('status', 'selesai')->count();
        $totalProses = $pkl->where('status', 'proses')->count();
        $totalMitra = $pkl->pluck('dudi_id')->unique()->count();
        return view('pkl.index', compact('pkl', 'totalAktif', 'totalSelesai', 'totalProses', 'totalMitra'));
    }

    public function create()
    {
        $dudi = Dudi::all();
        $siswas = Siswa::whereIn('status_pkl', ['belum', 'proses'])->get();
        return view('pkl.create', compact('dudi', 'siswas'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'siswa_id' => 'required|exists:siswas,id',
                'dudi_id' => 'required|exists:dudis,id',
                'tanggal_mulai' => 'nullable|date',
                'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
                'status' => 'required|in:aktif,selesai,proses',
                'tahun_ajaran' => 'nullable|string|max:20',
                'keterangan' => 'nullable|string',
            ], [
                'siswa_id.required' => 'Nama siswa wajib dipilih!',
            ]);

            $siswa = Siswa::findOrFail($request->siswa_id);
            $dudi = Dudi::findOrFail($request->dudi_id);

            $pkl = new Pkl();
            $pkl->siswa_id = $siswa->id;
            $pkl->nama_siswa = $siswa->nama_lengkap;
            $pkl->nis = $siswa->nis;
            $pkl->kelas = $siswa->kelas;
            $pkl->jurusan = $siswa->jurusan;
            $pkl->dudi_id = $request->dudi_id;
            $pkl->tanggal_mulai = $request->tanggal_mulai;
            $pkl->tanggal_selesai = $request->tanggal_selesai;
            $pkl->status = $request->status;
            $pkl->tahun_ajaran = $request->tahun_ajaran;
            $pkl->keterangan = $request->keterangan ?? "Siswa atas nama " . $siswa->nama_lengkap . " telah ditempatkan untuk melaksanakan PKL di " . $dudi->nama . ".";
            $pkl->save();

            $siswa->update(['status_pkl' => $request->status]);

            Dudi::where('id', $request->dudi_id)->increment('terisi_pkl');

            ActivityHelper::log('menambahkan', 'pkls', $pkl->id, 'Siswa PKL: ' . $pkl->nama_siswa);
            return redirect()->route('pkl.index')->with('success', 'Data PKL berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Pkl $pkl)
    {
        try {
            $pkl->load('dudi');
            return view('pkl.show', compact('pkl'));
        } catch (\Exception $e) {
            return redirect()->route('pkl.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Pkl $pkl)
    {
        $dudi = Dudi::all();
        $siswas = Siswa::orderBy('nama_lengkap')->get();
        return view('pkl.edit', compact('pkl', 'dudi', 'siswas'));
    }

    public function update(Request $request, Pkl $pkl)
    {
        try {
            $request->validate([
                'siswa_id' => 'required|exists:siswas,id',
                'dudi_id' => 'required|exists:dudis,id',
                'tanggal_mulai' => 'nullable|date',
                'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
                'status' => 'required|in:aktif,selesai,proses',
                'tahun_ajaran' => 'nullable|string|max:20',
                'keterangan' => 'nullable|string',
            ], [
                'siswa_id.required' => 'Nama siswa wajib dipilih!',
            ]);

            $siswa = Siswa::findOrFail($request->siswa_id);
            $dudi = Dudi::findOrFail($request->dudi_id);
            $data = $request->all();
            $data['nama_siswa'] = $siswa->nama_lengkap;
            $data['nis'] = $siswa->nis;
            $data['kelas'] = $siswa->kelas;
            $data['jurusan'] = $siswa->jurusan;
            $data['keterangan'] = $request->keterangan ?? "Siswa atas nama " . $siswa->nama_lengkap . " telah ditempatkan untuk melaksanakan PKL di " . $dudi->nama . ".";

            // reset old siswa status_pkl if siswa_id changed
            if ($pkl->siswa_id && $pkl->siswa_id != $request->siswa_id) {
                Siswa::where('id', $pkl->siswa_id)->update(['status_pkl' => 'belum']);
            }

            $oldDudiId = $pkl->dudi_id;
            $pkl->update($data);

            // update new siswa status_pkl
            Siswa::where('id', $request->siswa_id)->update(['status_pkl' => $request->status]);

            if ($oldDudiId != $request->dudi_id) {
                if ($oldDudiId) {
                    Dudi::where('id', $oldDudiId)->where('terisi_pkl', '>', 0)->decrement('terisi_pkl');
                }
                if ($request->dudi_id) {
                    Dudi::where('id', $request->dudi_id)->increment('terisi_pkl');
                }
            }

            ActivityHelper::log('mengubah', 'pkls', $pkl->id, 'Siswa PKL: ' . $pkl->nama_siswa);
            return redirect()->route('pkl.index')->with('success', 'Data PKL berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Pkl $pkl)
    {
        try {
            $dudiId = $pkl->dudi_id;
            $nama = $pkl->nama_siswa;

            if ($pkl->siswa_id) {
                Siswa::where('id', $pkl->siswa_id)->update(['status_pkl' => 'belum']);
            }

            $pkl->delete();

            if ($dudiId) {
                Dudi::where('id', $dudiId)->where('terisi_pkl', '>', 0)->decrement('terisi_pkl');
            }

            ActivityHelper::log('menghapus', 'pkls', null, 'Siswa PKL: ' . $nama);
            return redirect()->route('pkl.index')->with('success', 'Data PKL berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function suratPengantar(Pkl $pkl)
    {
        try {
            $pkl->load('dudi', 'siswa');
            $settings = \App\Models\Setting::allSettings();
            $nomor_surat = 'PKL/' . date('Y') . '/' . str_pad($pkl->id, 3, '0', STR_PAD_LEFT);
            $tanggal_surat = now()->format('d F Y');

            $pdf = Pdf::loadView('pkl.surat-pengantar', compact('pkl', 'settings', 'nomor_surat', 'tanggal_surat'))
                ->setPaper('A4', 'portrait');

            return $pdf->download('Surat_Pengantar_PKL_' . $pkl->nama_siswa . '.pdf');
        } catch (\Exception $e) {
            return redirect()->route('pkl.index')->with('error', 'Gagal mengunduh surat pengantar: ' . $e->getMessage());
        }
    }
}
