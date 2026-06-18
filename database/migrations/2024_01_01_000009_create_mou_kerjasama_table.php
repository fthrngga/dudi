<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mou_kerjasama', function (Blueprint $table) {
            $table->foreignId('mou_id')->constrained()->onDelete('cascade');
            $table->foreignId('jenis_kerjasama_id')->constrained('jenis_kerjasamas')->onDelete('cascade');
            $table->primary(['mou_id', 'jenis_kerjasama_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mou_kerjasama');
    }
};
