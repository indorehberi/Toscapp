<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel cabang
        Schema::create('cabang', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('penanggung_jawab', 100);
            $table->text('alamat');
            $table->timestamps();
        });
        
        // Tabel gedung
        Schema::create('gedung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang')->onDelete('cascade');
            $table->string('nama', 100);
            $table->timestamps();
        });
        
        // Tabel ruang_kelas
        Schema::create('ruang_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gedung_id')->constrained('gedung')->onDelete('cascade');
            $table->string('nama', 50); // Ruang 1, Ruang 2, Lab Komputer, dll
            $table->integer('kapasitas')->default(10);
            $table->timestamps();
        });
        
        // Data awal untuk testing
        DB::table('cabang')->insert([
            ['nama' => 'Cabang Depok Utara', 'penanggung_jawab' => 'Budi Santoso', 'alamat' => 'Jl. Merdeka No. 123, Depok'],
        ]);
        
        $cabangId = DB::table('cabang')->first()->id;
        
        DB::table('gedung')->insert([
            ['cabang_id' => $cabangId, 'nama' => 'Gedung A'],
            ['cabang_id' => $cabangId, 'nama' => 'Gedung B'],
        ]);
        
        $gedungAId = DB::table('gedung')->where('nama', 'Gedung A')->first()->id;
        
        DB::table('ruang_kelas')->insert([
            ['gedung_id' => $gedungAId, 'nama' => 'Ruang 101', 'kapasitas' => 10],
            ['gedung_id' => $gedungAId, 'nama' => 'Ruang 102', 'kapasitas' => 10],
            ['gedung_id' => $gedungAId, 'nama' => 'Ruang 103', 'kapasitas' => 12],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('ruang_kelas');
        Schema::dropIfExists('gedung');
        Schema::dropIfExists('cabang');
    }
};