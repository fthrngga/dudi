<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::allSettings();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'nama_sekolah'      => 'required|string|max:255',
                'alamat_sekolah'    => 'required|string',
                'telepon_sekolah'   => 'nullable|string|max:50',
                'email_sekolah'     => 'nullable|email|max:255',
                'website_sekolah'   => 'nullable|string|max:255',
                'kota_sekolah'      => 'nullable|string|max:255',
                'provinsi_sekolah'  => 'nullable|string|max:255',
                'pimpinan_nama'     => 'nullable|string|max:255',
                'pimpinan_nip'      => 'nullable|string|max:100',
                'pimpinan_jabatan'  => 'nullable|string|max:255',
                'logo_sekolah'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);

            $fields = [
                'nama_sekolah', 'alamat_sekolah', 'telepon_sekolah', 'email_sekolah',
                'website_sekolah', 'kota_sekolah', 'provinsi_sekolah',
                'pimpinan_nama', 'pimpinan_nip', 'pimpinan_jabatan',
            ];

            foreach ($fields as $field) {
                if ($request->filled($field)) {
                    Setting::set($field, $request->$field);
                }
            }

            if ($request->hasFile('logo_sekolah')) {
                $oldLogo = Setting::get('logo_sekolah');
                if ($oldLogo) {
                    Storage::disk('public')->delete($oldLogo);
                }
                $path = $request->file('logo_sekolah')->store('logos', 'public');
                Setting::set('logo_sekolah', $path);
            }

            return redirect()->route('dashboard')
                ->with('success', 'Pengaturan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan pengaturan: ' . $e->getMessage());
        }
    }
}
