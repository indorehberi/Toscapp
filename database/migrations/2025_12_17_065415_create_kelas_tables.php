<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel kelas (master)
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 100);
            $table->foreignId('cabang_id')->constrained('cabang')->onDelete('cascade');
            $table->foreignId('gedung_id')->constrained('gedung')->onDelete('cascade');
            $table->foreignId('ruang_kelas_id')->constrained('ruang_kelas')->onDelete('cascade');
            $table->foreignId('jenjang_id')->constrained('jenjang')->onDelete('cascade');
            $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('hari', 20); // Senin, Selasa, Rabu, etc
            $table->integer('max_siswa')->default(10);
            $table->boolean('is_active')->default(true);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // Tabel pivot kelas_siswa
        Schema::create('kelas_siswa', function (Blueprint $table) {
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_bergabung')->default(now());
            $table->boolean('is_active')->default(true);
            $table->primary(['kelas_id', 'siswa_id']);
            $table->timestamps();
        });

        // Tabel pivot kelas_guru
        Schema::create('kelas_guru', function (Blueprint $table) {
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->primary(['kelas_id', 'guru_id']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kelas_guru');
        Schema::dropIfExists('kelas_siswa');
        Schema::dropIfExists('kelas');
    }
};