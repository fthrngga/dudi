<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerapanLulusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'mou_id',
        'dudi_id',
        'nama_alumni',
        'jurusan',
        'tahun_lulus',
        'posisi',
        'tanggal_masuk',
        'keterangan',
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
        'tanggal_masuk' => 'date',
    ];

    public function mou(): BelongsTo
    {
        return $this->belongsTo(Mou::class);
    }

    public function dudi(): BelongsTo
    {
        return $this->belongsTo(Dudi::class);
    }
}
