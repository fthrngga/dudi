<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('kurikulum_jenis_kerjasama');
    }

    public function down(): void
    {
        Schema::create('kurikulum_jenis_kerjasama', function (Blueprint $table) {
            $table->foreignId('kurikulum_id')->constrained('kurikulums')->onDelete('cascade');
            $table->foreignId('jenis_kerjasama_id')->constrained('jenis_kerja_samas')->onDelete('cascade');
            $table->primary(['kurikulum_id', 'jenis_kerjasama_id']);
        });
    }
};
