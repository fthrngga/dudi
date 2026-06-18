<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Mou;
use App\Models\Pkl;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PerusahaanDashboardController extends Controller
{
    private function getCurrentDudi(): ?Dudi
    {
        $user = Auth::user();

        $dudi = Dudi::find(session('perusahaan_dudi_id'));

        if ($dudi && $user && $user->dudis->contains($dudi->id)) {
            return $dudi;
        }

        $dudi = $user?->dudis->first();
        if ($dudi) {
            session(['perusahaan_dudi_id' => $dudi->id]);
        }

        return $dudi;
    }

    private function getCurrentUser(): ?\App\Models\User
    {
        return Auth::user();
    }

    public function index()
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return view('perusahaan.dashboard', [
                    'dudi' => null,
                    'totalMouAktif' => 0,
                    'totalMou' => 0,
                    'mouList' => collect(),
                    'totalPkl' => 0,
                    'pklAktif' => 0,
                    'pklList' => collect(),
                    'pklPerJurusan' => [],
                    'sisaKuota' => 0,
                ])->with('error', 'Profil perusahaan belum terhubung. Hubungi admin.');
            }

            $totalMou = Mou::where('dudi_id', $dudi->id)->count();
            $mouList = Mou::where('dudi_id', $dudi->id)
                ->orderBy('tanggal_mulai', 'desc')
                ->take(5)
                ->get();

            $totalMouAktif = Mou::where('dudi_id', $dudi->id)
                ->where('tanggal_berakhir', '>=', now())
                ->count();

            $totalPkl = Pkl::where('dudi_id', $dudi->id)->count();
            $pklAktif = Pkl::where('dudi_id', $dudi->id)
                ->where('status', 'aktif')
                ->count();

            $pklList = Pkl::where('dudi_id', $dudi->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $pklPerJurusan = Pkl::where('dudi_id', $dudi->id)
                ->whereNotNull('jurusan')
                ->selectRaw('jurusan, COUNT(*) as total')
                ->groupBy('jurusan')
                ->pluck('total', 'jurusan')
                ->toArray();

            $sisaKuota = max(0, ($dudi->kuota_pkl ?? 0) - ($dudi->terisi_pkl ?? 0));

            return view('perusahaan.dashboard', compact(
                'dudi', 'totalMouAktif', 'totalMou', 'mouList',
                'totalPkl', 'pklAktif', 'pklList', 'pklPerJurusan', 'sisaKuota'
            ));
        } catch (\Exception $e) {
            return view('perusahaan.dashboard', [
                'dudi' => null,
                'totalMouAktif' => 0,
                'totalMou' => 0,
                'mouList' => collect(),
                'totalPkl' => 0,
                'pklAktif' => 0,
                'pklList' => collect(),
                'pklPerJurusan' => [],
                'sisaKuota' => 0,
            ])->with('error', 'Gagal memuat dashboard: ' . $e->getMessage());
        }
    }

    public function profil()
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung. Hubungi admin.');
            }

            return view('perusahaan.profil', compact('dudi'));
        } catch (\Exception $e) {
            return redirect()->route('perusahaan.dashboard')->with('error', 'Gagal memuat profil: ' . $e->getMessage());
        }
    }

    public function updateProfil(Request $request)
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung.');
            }

            $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'telepon' => 'nullable|string|max:50',
                'alamat' => 'nullable|string',
                'kota' => 'nullable|string|max:100',
                'provinsi' => 'nullable|string|max:100',
                'bidang_usaha' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'nama_pic' => 'nullable|string|max:255',
                'whatsapp_pic' => 'nullable|string|max:50',
                'website' => 'nullable|url|max:255',
            ]);

            $dudi->update($request->only([
                'nama', 'email', 'telepon', 'alamat', 'kota', 'provinsi',
                'bidang_usaha', 'deskripsi', 'nama_pic', 'whatsapp_pic', 'website'
            ]));

            ActivityHelper::log('memperbarui', 'dudis', $dudi->id, "Profil {$dudi->nama} diperbarui oleh perusahaan");

            return redirect()->route('perusahaan.profil')->with('success', 'Profil perusahaan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

    public function uploadLogo(Request $request)
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung.');
            }

            $request->validate([
                'logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            if ($dudi->logo && Storage::disk('public')->exists($dudi->logo)) {
                Storage::disk('public')->delete($dudi->logo);
            }

            $path = $request->file('logo')->store('dudi_logos', 'public');
            $dudi->update(['logo' => $path]);

            ActivityHelper::log('mengunggah', 'dudis', $dudi->id, "Logo {$dudi->nama} diperbarui");

            return redirect()->route('perusahaan.profil')->with('success', 'Logo perusahaan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah logo: ' . $e->getMessage());
        }
    }

    public function mou()
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung.');
            }

            $mouList = Mou::where('dudi_id', $dudi->id)
                ->orderBy('tanggal_mulai', 'desc')
                ->get();

            $mouAktif = Mou::where('dudi_id', $dudi->id)
                ->where('tanggal_berakhir', '>=', now())
                ->first();

            return view('perusahaan.mou', compact('dudi', 'mouList', 'mouAktif'));
        } catch (\Exception $e) {
            return redirect()->route('perusahaan.dashboard')->with('error', 'Gagal memuat data MoU: ' . $e->getMessage());
        }
    }

    public function uploadMou(Request $request)
    {
        try {
            $dudi = $this->getCurrentDudi();

            if (!$dudi) {
                return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung.');
            }

            $request->validate([
                'nomor_mou' => 'required|string|max:255',
                'tanggal_mulai' => 'required|date',
                'tanggal_berakhir' => 'required|date|after:tanggal_mulai',
                'file_mou' => 'nullable|mimes:pdf,doc,docx|max:5120',
            ]);

            $data = $request->only(['nomor_mou', 'tanggal_mulai', 'tanggal_berakhir']);
            $data['dudi_id'] = $dudi->id;

            if ($request->hasFile('file_mou')) {
                $data['file_mou'] = $request->file('file_mou')->store('mou_documents', 'public');
            }

            Mou::create($data);

            ActivityHelper::log('menambahkan', 'mous', $dudi->id, "MoU baru {$request->nomor_mou} oleh perusahaan");

            return redirect()->route('perusahaan.mou')->with('success', 'Draf MoU baru berhasil diunggah.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah MoU: ' . $e->getMessage());
        }
    }

    public function pkl()
    {
        $dudi = $this->getCurrentDudi();

        if (!$dudi) {
            return redirect()->route('perusahaan.dashboard')->with('error', 'Profil perusahaan belum terhubung.');
        }

        try {
            $jurusanList = Pkl::where('dudi_id', $dudi->id)
                ->whereNotNull('jurusan')
                ->distinct()
                ->pluck('jurusan');

            $tahunAjaranList = Pkl::where('dudi_id', $dudi->id)
                ->whereNotNull('tahun_ajaran')
                ->distinct()
                ->pluck('tahun_ajaran');

            $pklList = Pkl::where('dudi_id', $dudi->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('perusahaan.pkl', compact('dudi', 'pklList', 'jurusanList', 'tahunAjaranList'));
        } catch (\Exception $e) {
            return redirect()->route('perusahaan.dashboard')->with('error', 'Gagal memuat data PKL: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6',
            'konfirmasi_password' => 'required|string|same:password_baru',
        ]);

        $user = Auth::user();

        if ($request->password_lama !== $user->password) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->password = $request->password_baru;
        $user->save();

        $dudi = $this->getCurrentDudi();
        if ($dudi) {
            $dudi->password_bawaan = $request->password_baru;
            $dudi->save();
        }

        ActivityHelper::log('memperbarui', 'users', $user->id, "Password akun perusahaan {$user->name} diubah");

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email_baru' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore(Auth::id())],
        ]);

        $user = Auth::user();

        $emailLama = $user->email;
        $user->email = $request->email_baru;
        $user->save();

        ActivityHelper::log('memperbarui', 'users', $user->id, "Email akun {$user->name} diubah dari {$emailLama} ke {$request->email_baru}");

        return back()->with('success', 'Email login berhasil diubah menjadi ' . $request->email_baru . '.');
    }
}
