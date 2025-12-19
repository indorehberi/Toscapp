<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit
    protected $table = 'mapel';
    
    // Kolom yang bisa diisi massal
    protected $fillable = ['nama'];
    
    // Nonaktifkan timestamps jika tidak perlu
    public $timestamps = true;
}