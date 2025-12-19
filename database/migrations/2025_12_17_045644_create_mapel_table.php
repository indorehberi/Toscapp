<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mapel', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100); // Matematika, Fisika, dll
            $table->timestamps();
        });
        
        // Data awal
        DB::table('mapel')->insert([
            ['nama' => 'Matematika'],
            ['nama' => 'Fisika'],
            ['nama' => 'Kimia'],
            ['nama' => 'Biologi'],
            ['nama' => 'Bahasa Indonesia'],
            ['nama' => 'Bahasa Inggris'],
            ['nama' => 'Sejarah'],
            ['nama' => 'Geografi'],
            ['nama' => 'Ekonomi'],
            ['nama' => 'Sosiologi'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('mapel');
    }
};