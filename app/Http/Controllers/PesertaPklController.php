<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPkl;
use App\Models\Dudi;
use App\Models\NilaiPkl;
use App\Models\Pkl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PesertaPklController extends Controller
{
    private function getPerusahaanId(): ?int
    {
        $user = Auth::user();

        $dudi = Dudi::find(session('perusahaan_dudi_id'));

        if ($dudi && $user && $user->dudis->contains($dudi->id)) {
            return $dudi->id;
        }

        $dudi = $user?->dudis->first();
        if ($dudi) {
            session(['perusahaan_dudi_id' => $dudi->id]);
            Log::info('Session perusahaan_dudi_id diperbarui dari fallback', [
                'user_id' => $user?->id,
                'dudi_id' => $dudi->id,
            ]);
        }

        return $dudi?->id;
    }

    private function validasiSiswaDiPerusahaan($siswaId, $perusahaanId): bool
    {
        return Pkl::where('dudi_id', $perusahaanId)
            ->where('user_id', $siswaId)
            ->exists();
    }

    public function getKehadiran($siswa_id)
    {
        try {
            $perusahaanId = $this->getPerusahaanId();
            if (!$perusahaanId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perusahaan tidak terdaftar.',
                ], 403);
            }

            if (!$this->validasiSiswaDiPerusahaan($siswa_id, $perusahaanId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa tidak ditemukan di perusahaan Anda.',
                ], 404);
            }

            $absensi = AbsensiPkl::where('siswa_id', $siswa_id)
                ->where('perusahaan_id', $perusahaanId)
                ->orderBy('tanggal', 'desc')
                ->get();

            $totalHadir = $absensi->where('status', 'Hadir')->count();
            $totalSakit = $absensi->where('status', 'Sakit')->count();
            $totalIzin = $absensi->where('status', 'Izin')->count();
            $totalAlpa = $absensi->where('status', 'Alpa')->count();

            $siswa = User::find($siswa_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'siswa' => $siswa ? [
                        'id' => $siswa->id,
                        'name' => $siswa->name,
                        'email' => $siswa->email,
                    ] : null,
                    'absensi' => $absensi->map(fn($a) => [
                        'id' => $a->id,
                        'tanggal' => $a->tanggal->format('d/m/Y'),
                        'jam_masuk' => $a->jam_masuk ? date('H:i', strtotime($a->jam_masuk)) : '-',
                        'jam_pulang' => $a->jam_pulang ? date('H:i', strtotime($a->jam_pulang)) : '-',
                        'status' => $a->status,
                        'catatan_kegiatan' => $a->catatan_kegiatan ?? '-',
                    ]),
                    'statistik' => [
                        'total' => $absensi->count(),
                        'hadir' => $totalHadir,
                        'sakit' => $totalSakit,
                        'izin' => $totalIzin,
                        'alpa' => $totalAlpa,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeNilai(Request $request, $siswa_id)
    {
        try {
            $perusahaanId = $this->getPerusahaanId();
            if (!$perusahaanId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perusahaan tidak terdaftar.',
                ], 403);
            }

            if (!$this->validasiSiswaDiPerusahaan($siswa_id, $perusahaanId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa tidak ditemukan di perusahaan Anda.',
                ], 404);
            }

            $existing = NilaiPkl::where('siswa_id', $siswa_id)
                ->where('perusahaan_id', $perusahaanId)
                ->first();

            if ($existing && $existing->is_locked) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nilai sudah dikunci dan tidak dapat diubah.',
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'nilai_kedisiplinan' => 'nullable|integer|min:0|max:100',
                'nilai_kerjasama' => 'nullable|integer|min:0|max:100',
                'nilai_sikap_kerja' => 'nullable|integer|min:0|max:100',
                'nilai_kompetensi_keahlian' => 'nullable|integer|min:0|max:100',
                'nilai_hasil_kerja' => 'nullable|integer|min:0|max:100',
                'catatan_pembimbing' => 'nullable|string|max:2000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $data = $request->only([
                'nilai_kedisiplinan',
                'nilai_kerjasama',
                'nilai_sikap_kerja',
                'nilai_kompetensi_keahlian',
                'nilai_hasil_kerja',
                'catatan_pembimbing',
            ]);
            $data['siswa_id'] = $siswa_id;
            $data['perusahaan_id'] = $perusahaanId;

            if ($request->boolean('is_locked')) {
                $data['is_locked'] = true;
            }

            $nilai = NilaiPkl::updateOrCreate(
                ['siswa_id' => $siswa_id, 'perusahaan_id' => $perusahaanId],
                $data
            );

            $nilai->hitungRataRata();
            $nilai->save();

            return response()->json([
                'success' => true,
                'message' => $existing ? 'Nilai berhasil diperbarui.' : 'Nilai berhasil disimpan.',
                'data' => [
                    'id' => $nilai->id,
                    'nilai_rata_rata' => $nilai->nilai_rata_rata,
                    'predikat' => $nilai->predikat,
                    'is_locked' => $nilai->is_locked,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
