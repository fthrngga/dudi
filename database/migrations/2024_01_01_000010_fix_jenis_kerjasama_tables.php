<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop FK constraint referencing old jenis_kerjasamas table
        Schema::table('mou_kerjasama', function (Blueprint $table) {
            $table->dropForeign(['jenis_kerjasama_id']);
        });

        // 2. Copy data from jenis_kerjasamas to jenis_kerja_samas (mapping nama_kerjasama → nama)
        $oldRecords = DB::table('jenis_kerjasamas')->get();
        foreach ($oldRecords as $record) {
            $exists = DB::table('jenis_kerja_samas')->where('nama', $record->nama_kerjasama)->exists();
            if (!$exists) {
                DB::table('jenis_kerja_samas')->insert([
                    'nama' => $record->nama_kerjasama,
                    'deskripsi' => null,
                    'status' => 'aktif',
                    'created_at' => $record->created_at ?? now(),
                    'updated_at' => $record->updated_at ?? now(),
                ]);
            }
        }

        // 3. Update mou_kerjasama pivot to reference new IDs in jenis_kerja_samas
        $pivotRecords = DB::table('mou_kerjasama')->get();
        foreach ($pivotRecords as $pivot) {
            $oldName = DB::table('jenis_kerjasamas')
                ->where('id', $pivot->jenis_kerjasama_id)
                ->value('nama_kerjasama');
            if ($oldName) {
                $newId = DB::table('jenis_kerja_samas')
                    ->where('nama', $oldName)
                    ->value('id');
                if ($newId) {
                    DB::table('mou_kerjasama')
                        ->where('mou_id', $pivot->mou_id)
                        ->where('jenis_kerjasama_id', $pivot->jenis_kerjasama_id)
                        ->update(['jenis_kerjasama_id' => $newId]);
                }
            }
        }

        // 4. Drop old jenis_kerjasamas table
        Schema::dropIfExists('jenis_kerjasamas');

        // 5. Add FK constraint referencing new jenis_kerja_samas table
        Schema::table('mou_kerjasama', function (Blueprint $table) {
            $table->foreign('jenis_kerjasama_id')
                  ->references('id')
                  ->on('jenis_kerja_samas')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('mou_kerjasama', function (Blueprint $table) {
            $table->dropForeign(['jenis_kerjasama_id']);
        });

        Schema::create('jenis_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kerjasama');
            $table->timestamps();
        });

        $records = DB::table('jenis_kerja_samas')->get();
        foreach ($records as $record) {
            DB::table('jenis_kerjasamas')->insert([
                'nama_kerjasama' => $record->nama,
                'created_at' => $record->created_at,
                'updated_at' => $record->updated_at,
            ]);
        }

        Schema::table('mou_kerjasama', function (Blueprint $table) {
            $table->foreign('jenis_kerjasama_id')
                  ->references('id')
                  ->on('jenis_kerjasamas')
                  ->onDelete('cascade');
        });
    }
};
