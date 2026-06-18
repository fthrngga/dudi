<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Beasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'mou_id',
        'dudi_id',
        'nama_siswa',
        'nisn',
        'nominal',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status_beasiswa',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'status_beasiswa' => 'string',
    ];

    public function dudi(): BelongsTo
    {
        return $this->belongsTo(Dudi::class);
    }

    public function mou(): BelongsTo
    {
        return $this->belongsTo(Mou::class);
    }
}
