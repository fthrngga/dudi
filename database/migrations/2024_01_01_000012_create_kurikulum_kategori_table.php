<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum_kategori', function (Blueprint $table) {
            $table->foreignId('kurikulum_id')->constrained('kurikulums')->onDelete('cascade');
            $table->foreignId('kategori_kerjasama_id')->constrained('kategori_kerjasamas')->onDelete('cascade');
            $table->primary(['kurikulum_id', 'kategori_kerjasama_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum_kategori');
    }
};
