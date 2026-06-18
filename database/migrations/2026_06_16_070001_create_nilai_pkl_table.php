<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_pkl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('perusahaan_id')->constrained('dudis')->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai_kedisiplinan')->nullable();
            $table->unsignedTinyInteger('nilai_kerjasama')->nullable();
            $table->unsignedTinyInteger('nilai_sikap_kerja')->nullable();
            $table->unsignedTinyInteger('nilai_kompetensi_keahlian')->nullable();
            $table->unsignedTinyInteger('nilai_hasil_kerja')->nullable();
            $table->decimal('nilai_rata_rata', 5, 2)->nullable();
            $table->char('predikat', 2)->nullable();
            $table->text('catatan_pembimbing')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();

            $table->unique(['siswa_id', 'perusahaan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_pkl');
    }
};
