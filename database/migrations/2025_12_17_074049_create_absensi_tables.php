<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel pertemuan (jadwal kelas yang berjalan)
        Schema::create('pertemuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_mulai_aktual')->nullable(); // Jam mulai sebenarnya
            $table->time('jam_selesai_aktual')->nullable(); // Jam selesai sebenarnya
            $table->string('topik')->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('selesai')->default(false);
            $table->timestamps();
            
            $table->unique(['kelas_id', 'tanggal']);
        });

        // Tabel absensi per siswa
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_id')->constrained('pertemuan')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->boolean('hadir')->default(false);
            $table->time('jam_datang')->nullable();
            $table->integer('menit_telat')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->unique(['pertemuan_id', 'siswa_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('pertemuan');
    }
};