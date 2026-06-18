<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelajaran_kategori', function (Blueprint $table) {
            $table->foreignId('pembelajaran_id')->constrained('pembelajarans')->onDelete('cascade');
            $table->foreignId('kategori_kerjasama_id')->constrained('kategori_kerjasamas')->onDelete('cascade');
            $table->primary(['pembelajaran_id', 'kategori_kerjasama_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelajaran_kategori');
    }
};
