<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenjang', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50); // SD, SMP, SMA, Calistung
            $table->timestamps();
        });
        
        // Data awal
        DB::table('jenjang')->insert([
            ['nama' => 'SD'],
            ['nama' => 'SMP'], 
            ['nama' => 'SMA'],
            ['nama' => 'Calistung'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('jenjang');
    }
};