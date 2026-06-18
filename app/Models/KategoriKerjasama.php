<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKerjasama extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'deskripsi'];

    public function mous()
    {
        return $this->belongsToMany(Mou::class, 'mou_kategori');
    }

    public function kurikulums()
    {
        return $this->belongsToMany(Kurikulum::class, 'kurikulum_kategori');
    }

    public function pembelajarans()
    {
        return $this->belongsToMany(Pembelajaran::class, 'pembelajaran_kategori');
    }
}
