<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Dudi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_dudi',
        'password_bawaan',
        'nama',
        'jenis',
        'alamat',
        'kota',
        'provinsi',
        'telepon',
        'email',
        'website',
        'bidang_usaha',
        'deskripsi',
        'nama_pic',
        'whatsapp_pic',
        'kuota_pkl',
        'terisi_pkl',
        'keahlian_dibutuhkan',
        'logo',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($dudi) {
            if (!$dudi->kode_dudi) {
                $dudi->kode_dudi = static::generateKodeUnik();
            }
            if (!$dudi->password_bawaan) {
                $dudi->password_bawaan = 'DUDI' . Str::upper(Str::random(5));
            }
        });
    }

    public static function generateKodeUnik(): string
    {
        do {
            $kode = 'DUDI-' . Str::upper(Str::random(3));
        } while (static::where('kode_dudi', $kode)->exists());

        return $kode;
    }

    protected $casts = [
        'kuota_pkl' => 'integer',
        'terisi_pkl' => 'integer',
        'status' => 'string',
    ];

    public function mous()
    {
        return $this->hasMany(Mou::class);
    }

    public function kurikulums()
    {
        return $this->hasMany(Kurikulum::class);
    }

    public function pembelajarans()
    {
        return $this->hasMany(Pembelajaran::class);
    }

    public function pkls()
    {
        return $this->hasMany(Pkl::class);
    }

    public function beasiswas()
    {
        return $this->hasMany(Beasiswa::class);
    }

    public function serapanLulusans()
    {
        return $this->hasMany(SerapanLulusan::class);
    }

    public function kategoriDudis()
    {
        return $this->belongsToMany(KategoriDudi::class, 'dudi_kategori_dudi');
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function getUserAttribute()
    {
        return $this->users()->first();
    }

    public function kuotaPenuh(): bool
    {
        return $this->kuota_pkl > 0 && $this->terisi_pkl >= $this->kuota_pkl;
    }
}
