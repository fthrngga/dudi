<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriDudi extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kategori'];

    public function dudis()
    {
        return $this->belongsToMany(Dudi::class, 'dudi_kategori_dudi');
    }
}
