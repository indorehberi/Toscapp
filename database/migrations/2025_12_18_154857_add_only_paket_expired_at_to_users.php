<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek apakah kolom sudah ada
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
        if (Schema::hasColumn('users', 'paket_expired_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('paket_expired_at');
            });
        }
    }
};