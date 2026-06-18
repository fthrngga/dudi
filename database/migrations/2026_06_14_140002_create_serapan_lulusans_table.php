<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serapan_lulusans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mou_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dudi_id')->constrained()->cascadeOnDelete();
            $table->string('nama_alumni');
            $table->string('jurusan')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('posisi')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serapan_lulusans');
    }
};
