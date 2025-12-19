<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'cabang_id',
        'gedung_id',
        'ruang_kelas_id',
        'jenjang_id',
        'jam_mulai',
        'jam_selesai',
        'hari',
        'max_siswa',
        'is_active',
        'deskripsi',
    ];

    protected $casts = [
        'hari' => 'array',      // ✅ multiple select hari
        'is_active' => 'boolean',
    ];

    /* =======================
     | RELASI MASTER
     ======================= */

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    public function ruangKelas()
    {
        return $this->belongsTo(RuangKelas::class);
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    /* =======================
     | RELASI MANY TO MANY
     ======================= */

    // ✅ MAPEL MULTIPLE SELECT
    public function mapel()
{
    return $this->belongsToMany(
        Mapel::class,
        'kelas_mapel',
        'kelas_id',
        'mapel_id'
    );
}

    // Guru pengajar
    public function guru()
    {
        return $this->belongsToMany(
            User::class,
            'kelas_guru',
            'kelas_id',
            'guru_id'
        )->withTimestamps();
    }

    // Siswa
    public function siswa()
    {
        return $this->belongsToMany(
            User::class,
            'kelas_siswa',
            'kelas_id',
            'siswa_id'
        )
        ->withPivot('tanggal_bergabung', 'is_active')
        ->withTimestamps();
    }

    /* =======================
     | HELPER
     ======================= */

    public function isFull()
    {
        return $this->siswa()->count() >= $this->max_siswa;
    }

    public function sisaKuota()
    {
        return max(0, $this->max_siswa - $this->siswa()->count());
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
