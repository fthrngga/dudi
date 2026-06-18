<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiPkl extends Model
{
    use HasFactory;

    protected $table = 'nilai_pkl';

    protected $fillable = [
        'siswa_id',
        'perusahaan_id',
        'nilai_kedisiplinan',
        'nilai_kerjasama',
        'nilai_sikap_kerja',
        'nilai_kompetensi_keahlian',
        'nilai_hasil_kerja',
        'nilai_rata_rata',
        'predikat',
        'catatan_pembimbing',
        'is_locked',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Dudi::class, 'perusahaan_id');
    }

    public function hitungRataRata(): self
    {
        $nilai = collect([
            $this->nilai_kedisiplinan,
            $this->nilai_kerjasama,
            $this->nilai_sikap_kerja,
            $this->nilai_kompetensi_keahlian,
            $this->nilai_hasil_kerja,
        ])->filter(fn($v) => !is_null($v));

        if ($nilai->isEmpty()) {
            $this->nilai_rata_rata = null;
            $this->predikat = null;
            return $this;
        }

        $this->nilai_rata_rata = round($nilai->average(), 2);

        $this->predikat = match (true) {
            $this->nilai_rata_rata >= 85 => 'A',
            $this->nilai_rata_rata >= 75 => 'B',
            $this->nilai_rata_rata >= 65 => 'C',
            $this->nilai_rata_rata >= 50 => 'D',
            default => 'E',
        };

        return $this;
    }
}
