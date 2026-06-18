<?php

namespace App\Http\Controllers;

use App\Models\AgendaKegiatan;
use App\Models\Mou;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class AgendaKegiatanController extends Controller
{
    public function index()
    {
        $agenda = AgendaKegiatan::with('mou.dudi')->latest()->get();
        $totalRencana = $agenda->where('status', 'rencana')->count();
        $totalTerlaksana = $agenda->where('status', 'terlaksana')->count();
        return view('agenda_kegiatan.index', compact('agenda', 'totalRencana', 'totalTerlaksana'));
    }

    public function create()
    {
        $mou = Mou::with('dudi')->get();
        return view('agenda_kegiatan.create', compact('mou'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mou_id' => 'required|exists:mous,id',
            'tanggal' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:255',
            'status' => 'required|in:rencana,terlaksana',
            'bukti_kegiatan' => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        $data = $request->except('bukti_kegiatan');

        if ($request->hasFile('bukti_kegiatan')) {
            $data['bukti_kegiatan'] = $request->file('bukti_kegiatan')->store('bukti_kegiatan', 'public');
        }

        try {
            $agenda = AgendaKegiatan::create($data);

            ActivityHelper::log('menambahkan', 'agenda_kegiatans', $agenda->id, 'Kegiatan: ' . $request->jenis_kegiatan);
            return redirect()->route('agenda-kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show(AgendaKegiatan $agendaKegiatan)
    {
        try {
            $agendaKegiatan->load('mou.dudi');
            return view('agenda_kegiatan.show', compact('agendaKegiatan'));
        } catch (\Exception $e) {
            return redirect()->route('agenda-kegiatan.index')->with('error', 'Gagal memuat detail: ' . $e->getMessage());
        }
    }

    public function edit(AgendaKegiatan $agendaKegiatan)
    {
        $mou = Mou::with('dudi')->get();
        return view('agenda_kegiatan.edit', compact('agendaKegiatan', 'mou'));
    }

    public function update(Request $request, AgendaKegiatan $agendaKegiatan)
    {
        $request->validate([
            'mou_id' => 'required|exists:mous,id',
            'tanggal' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:255',
            'status' => 'required|in:rencana,terlaksana',
            'bukti_kegiatan' => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        $data = $request->except('bukti_kegiatan');

        if ($request->hasFile('bukti_kegiatan')) {
            if ($agendaKegiatan->bukti_kegiatan) {
                \Storage::disk('public')->delete($agendaKegiatan->bukti_kegiatan);
            }
            $data['bukti_kegiatan'] = $request->file('bukti_kegiatan')->store('bukti_kegiatan', 'public');
        }

        try {
            $agendaKegiatan->update($data);

            ActivityHelper::log('mengubah', 'agenda_kegiatans', $agendaKegiatan->id, 'Kegiatan: ' . $request->jenis_kegiatan);
            return redirect()->route('agenda-kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(AgendaKegiatan $agendaKegiatan)
    {
        try {
            $nama = $agendaKegiatan->jenis_kegiatan;
            if ($agendaKegiatan->bukti_kegiatan) {
                \Storage::disk('public')->delete($agendaKegiatan->bukti_kegiatan);
            }
            $agendaKegiatan->delete();

            ActivityHelper::log('menghapus', 'agenda_kegiatans', null, 'Kegiatan: ' . $nama);
            return redirect()->route('agenda-kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
