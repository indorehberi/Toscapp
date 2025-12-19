<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek apakah kolom sudah ada di tabel kelas
        if (Schema::hasColumn('kelas', 'kelas_paket_id')) {
            Schema::table('kelas', function (Blueprint $table) {
                // Cek apakah constraint sudah ada
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $tableDetails = $sm->listTableDetails('kelas');
                
                if (!$tableDetails->hasForeignKey('kelas_kelas_paket_id_foreign')) {
                    $table->foreign('kelas_paket_id')
                          ->references('id')
                          ->on('kelas_paket')
                          ->onDelete('set null');
                }
            });
        }

        // Cek apakah kolom sudah ada di tabel users
        if (Schema::hasColumn('users', 'kelas_paket_id')) {
            Schema::table('users', function (Blueprint $table) {
                // Cek apakah constraint sudah ada
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $tableDetails = $sm->listTableDetails('users');
                
                if (!$tableDetails->hasForeignKey('users_kelas_paket_id_foreign')) {
                    $table->foreign('kelas_paket_id')
                          ->references('id')
                          ->on('kelas_paket')
                          ->onDelete('set null');
                }
            });
        }

        // Cek apakah kolom paket_expired_at sudah ada di users
        if (!Schema::hasColumn('users', 'paket_expired_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->date('paket_expired_at')
                      ->nullable()
                      ->after('kelas_paket_id');
            });
        }
    }

    public function down()
    {
        // Tidak perlu rollback untuk safety
    }
};