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
        Schema::dropIfExists('pembelajaran_jenis_kerjasama');
    }

    public function down(): void
    {
        Schema::create('pembelajaran_jenis_kerjasama', function (Blueprint $table) {
            $table->foreignId('pembelajaran_id')->constrained('pembelajarans')->onDelete('cascade');
            $table->foreignId('jenis_kerjasama_id')->constrained('jenis_kerja_samas')->onDelete('cascade');
            $table->primary(['pembelajaran_id', 'jenis_kerjasama_id']);
        });
    }
};
