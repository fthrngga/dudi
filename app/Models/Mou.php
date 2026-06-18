<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Mou extends Model
{
    use HasFactory;

    protected $fillable = [
        'dudi_id',
        'nomor_mou',
        'tanggal_mulai',
        'tanggal_berakhir',
        'file_pdf',
        'file_mou',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    protected $appends = ['status_mou'];

    public function dudi()
    {
        return $this->belongsTo(Dudi::class);
    }

    public function kategoriKerjasama()
    {
        return $this->belongsToMany(KategoriKerjasama::class, 'mou_kategori');
    }

    public function agendaKegiatans()
    {
        return $this->hasMany(AgendaKegiatan::class);
    }

    public function serapanLulusans()
    {
        return $this->hasMany(SerapanLulusan::class);
    }

    public function beasiswas()
    {
        return $this->hasMany(Beasiswa::class);
    }

    public function getStatusMouAttribute()
    {
        $now = Carbon::now();
        $akhir = Carbon::parse($this->tanggal_berakhir);
        $sisa = $now->diffInDays($akhir, false);

        if ($sisa < 0) {
            return 'Berakhir';
        } elseif ($sisa <= 30) {
            return 'Akan Berakhir';
        } else {
            return 'Aktif';
        }
    }
}
