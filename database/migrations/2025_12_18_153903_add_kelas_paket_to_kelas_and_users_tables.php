<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tambah kelas_paket_id ke tabel kelas
        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('kelas_paket_id')
                  ->nullable()
                  ->after('jenjang_id')
                  ->constrained('kelas_paket')
                  ->onDelete('set null');
        });

        // Tambah kelas_paket_id ke tabel users (untuk siswa)
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('kelas_paket_id')
                  ->nullable()
                  ->after('pilihan_jenjang')
                  ->constrained('kelas_paket')
                  ->onDelete('set null');
            
            $table->date('paket_expired_at')
                  ->nullable()
                  ->after('kelas_paket_id');
        });
    }

    public function down()
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign(['kelas_paket_id']);
            $table->dropColumn('kelas_paket_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kelas_paket_id']);
            $table->dropColumn(['kelas_paket_id', 'paket_expired_at']);
        });
    }
};