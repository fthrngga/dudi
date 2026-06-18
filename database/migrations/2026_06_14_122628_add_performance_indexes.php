<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dudis', function (Blueprint $table) {
            $table->index('jenis');
            $table->index('status');
            $table->index('nama');
        });

        Schema::table('mous', function (Blueprint $table) {
            $table->index('tanggal_berakhir');
            $table->index('tanggal_mulai');
        });

        Schema::table('pkls', function (Blueprint $table) {
            $table->index('jurusan');
            $table->index('status');
            $table->index('tahun_ajaran');
            $table->index('tanggal_mulai');
        });

        Schema::table('pembelajarans', function (Blueprint $table) {
            $table->index('instruktur');
        });
    }

    public function down(): void
    {
        Schema::table('dudis', function (Blueprint $table) {
            $table->dropIndex(['jenis']);
            $table->dropIndex(['status']);
            $table->dropIndex(['nama']);
        });

        Schema::table('mous', function (Blueprint $table) {
            $table->dropIndex(['tanggal_berakhir']);
            $table->dropIndex(['tanggal_mulai']);
        });

        Schema::table('pkls', function (Blueprint $table) {
            $table->dropIndex(['jurusan']);
            $table->dropIndex(['status']);
            $table->dropIndex(['tahun_ajaran']);
            $table->dropIndex(['tanggal_mulai']);
        });

        Schema::table('pembelajarans', function (Blueprint $table) {
            $table->dropIndex(['instruktur']);
        });
    }
};
