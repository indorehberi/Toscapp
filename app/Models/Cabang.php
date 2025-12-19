<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory;

    protected $table = 'cabang';
    protected $fillable = ['nama', 'penanggung_jawab', 'alamat'];
    public $timestamps = true;
    
    public function gedung()
    {
        return $this->hasMany(Gedung::class);
    }
}