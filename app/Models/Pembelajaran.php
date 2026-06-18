<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'dudi_id',
        'materi',
        'instruktur',
        'jam_pelajaran',
    ];

    protected $casts = [
        'jam_pelajaran' => 'integer',
    ];

    public function dudi()
    {
        return $this->belongsTo(Dudi::class);
    }

    public function kategoriKerjasama()
    {
        return $this->belongsToMany(KategoriKerjasama::class, 'pembelajaran_kategori');
    }

}
