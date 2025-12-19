<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    use HasFactory;

    protected $table = 'pertemuan';
    
    protected $fillable = [
        'kelas_id', 'tanggal', 'jam_mulai_aktual', 'jam_selesai_aktual',
        'topik', 'catatan', 'selesai'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai_aktual' => 'datetime:H:i',
        'jam_selesai_aktual' => 'datetime:H:i',
        'selesai' => 'boolean',
    ];

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi ke absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    // Relasi ke siswa melalui absensi
    public function siswa()
    {
        return $this->belongsToMany(User::class, 'absensi', 'pertemuan_id', 'siswa_id')
                    ->withPivot('hadir', 'jam_datang', 'menit_telat', 'keterangan')
                    ->withTimestamps();
    }

    // Scope untuk pertemuan hari ini
    public function scopeHariIni($query)
    {
        return $query->where('tanggal', today());
    }

    // Scope untuk pertemuan aktif
    public function scopeAktif($query)
    {
        return $query->where('selesai', false);
    }

    // Hitung jumlah hadir
    public function jumlahHadir()
    {
        return $this->absensi()->where('hadir', true)->count();
    }

    // Hitung jumlah tidak hadir
    public function jumlahTidakHadir()
    {
        return $this->absensi()->where('hadir', false)->count();
    }
}