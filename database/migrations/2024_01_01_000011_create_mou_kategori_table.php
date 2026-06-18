<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mou_kategori', function (Blueprint $table) {
            $table->foreignId('mou_id')->constrained()->onDelete('cascade');
            $table->foreignId('kategori_kerjasama_id')->constrained('kategori_kerjasamas')->onDelete('cascade');
            $table->primary(['mou_id', 'kategori_kerjasama_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mou_kategori');
    }
};
