<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pkl extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'nama_siswa',
        'kelas',
        'nis',
        'jurusan',
        'dudi_id',
        'user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'tahun_ajaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'status' => 'string',
    ];

    public function dudi()
    {
        return $this->belongsTo(Dudi::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
