<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dudis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenis')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('bidang_usaha')->nullable();
            $table->string('logo')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('nama_pic')->nullable();
            $table->string('whatsapp_pic')->nullable();
            $table->integer('kuota_pkl')->default(0);
            $table->string('keahlian_dibutuhkan')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dudis');
    }
};
