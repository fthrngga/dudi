<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_dudis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->timestamps();
        });

        Schema::create('dudi_kategori_dudi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dudi_id')->constrained()->onDelete('cascade');
            $table->foreignId('kategori_dudi_id')->constrained('kategori_dudis')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dudi_kategori_dudi');
        Schema::dropIfExists('kategori_dudis');
    }
};
