<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiPkl extends Model
{
    use HasFactory;

    protected $table = 'absensi_pkl';

    protected $fillable = [
        'siswa_id',
        'perusahaan_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'catatan_kegiatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Dudi::class, 'perusahaan_id');
    }
}
