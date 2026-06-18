<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    use HasFactory;

    protected $fillable = [
        'dudi_id',
        'judul_kegiatan',
        'deskripsi',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function dudi()
    {
        return $this->belongsTo(Dudi::class);
    }

    public function kategoriKerjasama()
    {
        return $this->belongsToMany(KategoriKerjasama::class, 'kurikulum_kategori');
    }

}
