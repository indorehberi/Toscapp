<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kelas_paket', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50); // Kls 4, Kls 5, Kls 6, Kls 7, dll
            $table->foreignId('jenjang_id')->constrained('jenjang')->onDelete('cascade');
            $table->timestamps();
        });
        
        // Data awal
        $jenjangSD = DB::table('jenjang')->where('nama', 'SD')->first()->id;
        $jenjangSMP = DB::table('jenjang')->where('nama', 'SMP')->first()->id;
        $jenjangSMA = DB::table('jenjang')->where('nama', 'SMA')->first()->id;
        $jenjangCalistung = DB::table('jenjang')->where('nama', 'Calistung')->first()->id;
        
        DB::table('kelas_paket')->insert([
            // SD
            ['nama' => 'Kelas 4', 'jenjang_id' => $jenjangSD],
            ['nama' => 'Kelas 5', 'jenjang_id' => $jenjangSD],
            ['nama' => 'Kelas 6', 'jenjang_id' => $jenjangSD],
            // SMP
            ['nama' => 'Kelas 7', 'jenjang_id' => $jenjangSMP],
            ['nama' => 'Kelas 8', 'jenjang_id' => $jenjangSMP],
            ['nama' => 'Kelas 9', 'jenjang_id' => $jenjangSMP],
            // SMA
            ['nama' => 'Kelas 10', 'jenjang_id' => $jenjangSMA],
            ['nama' => 'Kelas 11', 'jenjang_id' => $jenjangSMA],
            ['nama' => 'Kelas 12', 'jenjang_id' => $jenjangSMA],
            // Calistung
            ['nama' => 'Calistung Dasar', 'jenjang_id' => $jenjangCalistung],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('kelas_paket');
    }
};