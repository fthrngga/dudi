<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mou_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis_kegiatan');
            $table->enum('status', ['rencana', 'terlaksana'])->default('rencana');
            $table->string('bukti_kegiatan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_kegiatans');
    }
};
