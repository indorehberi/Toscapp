<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangKelas extends Model
{
    use HasFactory;

    protected $table = 'ruang_kelas';
    
    protected $fillable = ['gedung_id', 'nama', 'kapasitas'];

    // Relasi ke gedung
    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }
}