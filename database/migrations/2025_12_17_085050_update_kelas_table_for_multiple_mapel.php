<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Ubah mapel_id jadi JSON untuk multiple mapel
        Schema::table('kelas', function (Blueprint $table) {
            // Ubah mapel_id menjadi mapel_ids (JSON)
            $table->json('mapel_ids')->nullable()->after('jenjang_id');
            // Ubah hari menjadi JSON untuk multiple hari
            $table->json('hari')->change();
        });
        
        // Copy data dari mapel_id ke mapel_ids
        DB::statement("UPDATE kelas SET mapel_ids = JSON_ARRAY(mapel_id)");
        
        // Buat tabel pivot untuk hubungan many-to-many mapel (opsional, untuk relationship)
        Schema::create('kelas_mapel', function (Blueprint $table) {
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
            $table->primary(['kelas_id', 'mapel_id']);
        });
        
        // Isi tabel pivot dari data yang ada
        DB::statement("INSERT INTO kelas_mapel (kelas_id, mapel_id) SELECT id, mapel_id FROM kelas");
    }

    public function down()
    {
        Schema::dropIfExists('kelas_mapel');
        
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn('mapel_ids');
            $table->string('hari', 20)->change();
        });
    }
};