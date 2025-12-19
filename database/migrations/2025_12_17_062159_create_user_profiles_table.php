<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->json('extra_data')->nullable(); // Untuk data spesifik siswa/guru
            $table->timestamps();
        });

        // Tambah kolom untuk data spesifik
        Schema::table('users', function (Blueprint $table) {
            // Untuk siswa
            $table->string('asal_sekolah')->nullable();
            $table->string('kelas')->nullable(); // Kelas 4, Kelas 5, dll
            $table->foreignId('kelas_paket_id')->nullable()->constrained('kelas_paket');
            
            // Untuk guru
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->json('mapel_bisa_diajar')->nullable(); // JSON array mapel_id
            $table->json('jenjang_bisa_diajar')->nullable(); // JSON array jenjang_id
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_profiles');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['asal_sekolah', 'kelas', 'kelas_paket_id', 'pendidikan_terakhir', 
                               'pekerjaan', 'mapel_bisa_diajar', 'jenjang_bisa_diajar']);
        });
    }
};