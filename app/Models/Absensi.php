<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    
    protected $fillable = [
        'pertemuan_id', 'siswa_id', 'hadir', 'jam_datang', 
        'menit_telat', 'keterangan'
    ];

    protected $casts = [
        'hadir' => 'boolean',
        'jam_datang' => 'datetime:H:i',
    ];

    // Relasi ke pertemuan
    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }

    // Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    // Accessor untuk status kehadiran
    public function getStatusAttribute()
    {
        if (!$this->hadir) {
            return 'Tidak Hadir';
        }
        
        if ($this->menit_telat > 0) {
            return 'Terlambat ' . $this->menit_telat . ' menit';
        }
        
        return 'Hadir';
    }

    // Accessor untuk warna status
    public function getStatusColorAttribute()
    {
        if (!$this->hadir) {
            return 'danger';
        }
        
        if ($this->menit_telat > 0) {
            return 'warning';
        }
        
        return 'success';
    }
}