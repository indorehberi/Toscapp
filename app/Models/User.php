<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'asal_sekolah',
        'kelas',
        'kelas_paket_id',
        'pendidikan_terakhir',
        'pekerjaan',
        'mapel_bisa_diajar',
        'jenjang_bisa_diajar',
        'no_telp_siswa',
        'no_telp_ortu',
        'alamat',
        'pilihan_jenjang',
        'no_telp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'mapel_bisa_diajar' => 'array',
        'jenjang_bisa_diajar' => 'array',
    ];
    
    // ============================================
    // BOOT METHOD - Untuk memastikan data JSON disimpan dengan benar
    // ============================================
    
    protected static function boot()
    {
        parent::boot();
        
        // Encode JSON sebelum save
        static::saving(function ($user) {
            if (is_array($user->mapel_bisa_diajar)) {
                $user->mapel_bisa_diajar = json_encode($user->mapel_bisa_diajar);
            }
            if (is_array($user->jenjang_bisa_diajar)) {
                $user->jenjang_bisa_diajar = json_encode($user->jenjang_bisa_diajar);
            }
        });
    }
    
    // ============================================
    // ACCESSORS - Untuk decode JSON saat diakses
    // ============================================
    
    /**
     * Get mapel_bisa_diajar as array
     */
    public function getMapelBisaDiajarAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        if (is_array($value)) {
            return $value;
        }
        
        return [];
    }
    
    /**
     * Get jenjang_bisa_diajar as array
     */
    public function getJenjangBisaDiajarAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        if (is_array($value)) {
            return $value;
        }
        
        return [];
    }
    
    // ============================================
    // RELATIONSHIPS
    // ============================================
    
    /**
     * Get the user's profile.
     */
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * Get the kelas paket for siswa.
     */
    public function kelasPaket()
    {
        return $this->belongsTo(KelasPaket::class, 'kelas_paket_id');
    }

    /**
     * Get the mapel bisa diajar for guru.
     */
    public function mapelBisaDiajar()
    {
        // $this->mapel_bisa_diajar sudah array karena accessor
        $mapelIds = $this->mapel_bisa_diajar;
        
        if (empty($mapelIds) || !is_array($mapelIds)) {
            return collect();
        }
        
        return \App\Models\Mapel::whereIn('id', $mapelIds)->get();
    }

    /**
     * Get the jenjang bisa diajar for guru.
     */
    public function jenjangBisaDiajar()
    {
        // $this->jenjang_bisa_diajar sudah array karena accessor
        $jenjangIds = $this->jenjang_bisa_diajar;
        
        if (empty($jenjangIds) || !is_array($jenjangIds)) {
            return collect();
        }
        
        return \App\Models\Jenjang::whereIn('id', $jenjangIds)->get();
    }

    /**
     * Scope query for siswa role.
     */
    public function scopeSiswa($query)
    {
        return $query->where('role', 'siswa');
    }

    /**
     * Scope query for guru role.
     */
    public function scopeGuru($query)
    {
        return $query->where('role', 'guru');
    }

    /**
     * Scope query for admin role.
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }
    
    // ============================================
    // HELPER METHODS
    // ============================================
    
    /**
     * Get mapel names (for display)
     */
    public function getMapelNamesAttribute()
    {
        $mapels = $this->mapelBisaDiajar();
        return $mapels->pluck('nama')->toArray();
    }
    
    /**
     * Get jenjang names (for display)
     */
    public function getJenjangNamesAttribute()
    {
        $jenjangs = $this->jenjangBisaDiajar();
        return $jenjangs->pluck('nama')->toArray();
    }
    

}