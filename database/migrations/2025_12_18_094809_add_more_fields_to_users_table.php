<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Field untuk siswa
            $table->string('no_telp_siswa')->nullable()->after('kelas');
            $table->string('no_telp_ortu')->nullable()->after('no_telp_siswa');
            $table->text('alamat')->nullable()->after('no_telp_ortu');
            $table->string('pilihan_jenjang')->nullable()->after('alamat');
            
            // Tambahkan juga untuk guru jika perlu
            $table->string('no_telp')->nullable()->after('jenjang_bisa_diajar');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'no_telp_siswa',
                'no_telp_ortu', 
                'alamat',
                'pilihan_jenjang',
                'no_telp'
            ]);
        });
    }
};