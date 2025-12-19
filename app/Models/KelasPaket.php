<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasPaket extends Model
{
    use HasFactory;

    protected $table = 'kelas_paket';
    protected $fillable = ['nama', 'jenjang_id'];
    public $timestamps = true;
    
    // Relasi ke jenjang
    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }
}