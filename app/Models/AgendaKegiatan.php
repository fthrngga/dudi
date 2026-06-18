<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgendaKegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'mou_id',
        'tanggal',
        'jenis_kegiatan',
        'status',
        'bukti_kegiatan',
        'deskripsi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status' => 'string',
    ];

    protected $appends = ['bukti_url'];

    public function mou(): BelongsTo
    {
        return $this->belongsTo(Mou::class);
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti_kegiatan ? asset('storage/' . $this->bukti_kegiatan) : null;
    }
}
