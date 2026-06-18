<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\User;
use App\Models\KategoriKerjasama;
use App\Models\Mou;
use App\Models\Pkl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\ActivityHelper;

class DudiController extends Controller
{
    public function index()
    {
        $dudi = Dudi::withCount(['mous', 'kurikulums', 'pembelajarans', 'pkls', 'users'])->get();
        $totalAktif = $dudi->where('status', 'aktif')->count();
        $totalMoU = $dudi->sum('mous_count');
        $totalKurikulum = $dudi->sum('kurikulums_count');
        $totalPembelajaran = $dudi->sum('pembelajarans_count');
        $totalPkl = $dudi->sum('pkls_count');
        $totalKategori = KategoriKerjasama::count();

        $mouAktif = Mou::whereDate('tanggal_berakhir', '>=', Carbon::now())->count();
        $pklBerlangsung = Pkl::where('status', 'aktif')->count();

        return view('dudi.index', compact(
            'dudi', 'totalAktif', 'totalMoU',
            'totalKurikulum', 'totalPembelajaran',
            'totalPkl', 'totalKategori',
            'mouAktif', 'pklBerlangsung'
        ));
    }

    public function create()
    {
        return view('dudi.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'jenis' => 'nullable|string|max:100',
                'alamat' => 'nullable|string',
                'kota' => 'nullable|string|max:100',
                'provinsi' => 'nullable|string|max:100',
                'telepon' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|url|max:255',
                'bidang_usaha' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'nama_pic' => 'nullable|string|max:255',
                'whatsapp_pic' => 'nullable|string|max:50',
                'kuota_pkl' => 'nullable|integer|min:0',
                'keahlian_dibutuhkan' => 'nullable|string',
                'status' => 'nullable|in:aktif,nonaktif',
            ]);

            $data = $request->all();

            if (!isset($data['status'])) {
                $data['status'] = 'aktif';
            }

            do {
                $kodeUnik = 'DUDI-' . Str::upper(Str::random(3));
            } while (Dudi::where('kode_dudi', $kodeUnik)->exists());
            $data['kode_dudi'] = $kodeUnik;

            $passwordBawaan = 'DUDI' . Str::upper(Str::random(5));
            $data['password_bawaan'] = $passwordBawaan;

            $emailSlug = Str::slug($data['nama']);
            $baseEmail = 'user.' . $emailSlug . '@gmail.com';
            $userEmail = $baseEmail;
            $counter = 1;
            while (User::where('email', $userEmail)->exists()) {
                $userEmail = 'user.' . $emailSlug . $counter . '@gmail.com';
                $counter++;
            }

            $user = User::create([
                'name' => $data['nama'],
                'email' => $userEmail,
                'password' => $passwordBawaan,
                'role' => 'perusahaan',
            ]);

            $dudi = Dudi::create($data);
            $dudi->users()->attach($user->id);

            ActivityHelper::log('menambahkan', 'dudis', $dudi->id, 'Mitra DUDI: ' . $request->nama);
            return redirect()->route('dudi.index')->with('success', 'Data Mitra Baru dan Akun Login Berhasil Ditambahkan! Kode: ' . $kodeUnik . ', Password: ' . $passwordBawaan);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(Dudi $dudi)
    {
        try {
            $dudi->load(['pkls', 'beasiswas', 'serapanLulusans', 'users']);
            $totalPkl = $dudi->pkls->count();
            $sisaKuota = $dudi->kuota_pkl - $totalPkl;
            $linkedIds = $dudi->users()->pluck('user_id');
            $availableUsers = User::where('role', 'perusahaan')
                ->whereNotIn('id', $linkedIds)
                ->get();
            return view('dudi.show', compact('dudi', 'totalPkl', 'sisaKuota', 'availableUsers'));
        } catch (\Exception $e) {
            return redirect()->route('dudi.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(Dudi $dudi)
    {
        return view('dudi.edit', compact('dudi'));
    }

    public function update(Request $request, Dudi $dudi)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'jenis' => 'nullable|string|max:100',
                'alamat' => 'nullable|string',
                'kota' => 'nullable|string|max:100',
                'provinsi' => 'nullable|string|max:100',
                'telepon' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|url|max:255',
                'bidang_usaha' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'nama_pic' => 'nullable|string|max:255',
                'whatsapp_pic' => 'nullable|string|max:50',
                'kuota_pkl' => 'nullable|integer|min:0',
                'keahlian_dibutuhkan' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            $data = $request->all();
            $dudi->update($data);
            ActivityHelper::log('mengubah', 'dudis', $dudi->id, 'Mitra DUDI: ' . $dudi->nama);
            return redirect()->route('dudi.index')->with('success', 'Data DUDI berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function exportPdf($id)
    {
        try {
            $dudi = \App\Models\Dudi::findOrFail($id);
            $dudi->load('pkls');
            $totalPkl = $dudi->pkls->count();
            $sisaKuota = $dudi->kuota_pkl - $totalPkl;
            $pdf = Pdf::loadView('dudi.pdf', compact('dudi', 'totalPkl', 'sisaKuota'))->setPaper('A4', 'portrait');
            return $pdf->download('Profil_DUDI_'.$dudi->nama.'.pdf');
        } catch (\Exception $e) {
            return redirect()->route('dudi.index')->with('error', 'Gagal mengunduh PDF: ' . $e->getMessage());
        }
    }

    public function linkUser(Request $request, Dudi $dudi)
    {
        try {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $user = User::findOrFail($request->user_id);

            if ($user->role !== 'perusahaan') {
                return redirect()->back()->with('error', 'Hanya akun dengan role Perusahaan yang dapat dihubungkan.');
            }

            if ($dudi->users()->where('user_id', $user->id)->exists()) {
                return redirect()->back()->with('error', "Akun {$user->email} sudah terhubung ke {$dudi->nama}.");
            }

            $dudi->users()->attach($user->id);
            ActivityHelper::log('menghubungkan', 'users', $user->id, "Akun {$user->email} dihubungkan ke {$dudi->nama}");

            return redirect()->route('dudi.show', $dudi)->with('success', "Akun {$user->email} berhasil dihubungkan ke {$dudi->nama}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghubungkan akun: ' . $e->getMessage());
        }
    }

    public function unlinkUser(Dudi $dudi, User $user)
    {
        try {
            $email = $user->email;
            $dudi->users()->detach($user->id);
            ActivityHelper::log('memutuskan', 'users', $user->id, "Akun {$email} diputus dari {$dudi->nama}");

            return redirect()->route('dudi.show', $dudi)->with('success', "Akun {$email} berhasil diputuskan dari {$dudi->nama}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memutuskan akun: ' . $e->getMessage());
        }
    }

    public function resetPasswordPerusahaan(Request $request, Dudi $dudi, User $user)
    {
        try {
            $request->validate(['password_baru' => 'required|string|min:6']);

            if (!$dudi->users()->where('user_id', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Akun tidak terhubung dengan perusahaan ini.'], 400);
            }

            $user->password = $request->password_baru;
            $user->save();

            $dudi->password_bawaan = $request->password_baru;
            $dudi->save();

            ActivityHelper::log('memperbarui', 'users', $user->id, "Password {$user->email} direset oleh admin dari {$dudi->nama}");

            return response()->json(['success' => true, 'password_baru' => $request->password_baru, 'message' => "Password {$user->email} berhasil direset."]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mereset password: ' . $e->getMessage()], 500);
        }
    }

    public function resetKodeDudi(Dudi $dudi)
    {
        try {
            do {
                $kodeBaru = 'DUDI-' . Str::upper(Str::random(3));
            } while (Dudi::where('kode_dudi', $kodeBaru)->where('id', '!=', $dudi->id)->exists());

            $dudi->kode_dudi = $kodeBaru;
            $dudi->save();

            ActivityHelper::log('memperbarui', 'dudis', $dudi->id, "Kode unik {$dudi->nama} direset jadi {$kodeBaru}");

            return response()->json(['success' => true, 'kode' => $kodeBaru, 'message' => "Kode unik {$dudi->nama} berhasil direset."]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mereset kode: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Dudi $dudi)
    {
        try {
            $nama = $dudi->nama;
            $dudi->delete();
            ActivityHelper::log('menghapus', 'dudis', null, 'Mitra DUDI: ' . $nama);
            return redirect()->route('dudi.index')->with('success', 'Data DUDI berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
