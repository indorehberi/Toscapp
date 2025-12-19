<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    use HasFactory;

    protected $table = 'gedung';
    
    protected $fillable = ['cabang_id', 'nama'];

    // Relasi ke cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    // Relasi ke ruang kelas
    public function ruangKelas()
    {
        return $this->hasMany(RuangKelas::class);
    }
}