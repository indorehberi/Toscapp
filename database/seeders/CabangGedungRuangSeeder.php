<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabang;
use App\Models\Gedung;
use App\Models\RuangKelas;
use Illuminate\Support\Str;

class CabangGedungRuangSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama jika perlu (optional)
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // RuangKelas::truncate();
        // Gedung::truncate();
        // Cabang::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Memulai seeding cabang, gedung, dan ruang kelas...');
        
        // Data 10 cabang
        $cabangData = [
            ['nama' => 'PUSAT DEPOK', 'penanggung_jawab' => 'Manager Pusat', 'alamat' => 'Jl. Pusat Depok No. 1'],
            ['nama' => 'Depok Utara', 'penanggung_jawab' => 'Manager Utara', 'alamat' => 'Jl. Depok Utara No. 10'],
            ['nama' => 'Depok Selatan', 'penanggung_jawab' => 'Manager Selatan', 'alamat' => 'Jl. Depok Selatan No. 20'],
            ['nama' => 'Depok Timur', 'penanggung_jawab' => 'Manager Timur', 'alamat' => 'Jl. Depok Timur No. 30'],
            ['nama' => 'Depok Barat', 'penanggung_jawab' => 'Manager Barat', 'alamat' => 'Jl. Depok Barat No. 40'],
            ['nama' => 'Margonda', 'penanggung_jawab' => 'Manager Margonda', 'alamat' => 'Jl. Margonda Raya No. 50'],
            ['nama' => 'Sawangan', 'penanggung_jawab' => 'Manager Sawangan', 'alamat' => 'Jl. Raya Sawangan No. 60'],
            ['nama' => 'Cimanggis', 'penanggung_jawab' => 'Manager Cimanggis', 'alamat' => 'Jl. Cimanggis No. 70'],
            ['nama' => 'Tapos', 'penanggung_jawab' => 'Manager Tapos', 'alamat' => 'Jl. Raya Tapos No. 80'],
            ['nama' => 'Cinere', 'penanggung_jawab' => 'Manager Cinere', 'alamat' => 'Jl. Cinere Raya No. 90'],
        ];
        
        foreach ($cabangData as $index => $cabangItem) {
            $cabangNumber = $index + 1;
            
            // Buat cabang
            $cabang = Cabang::create([
                'nama' => $cabangItem['nama'],
                'penanggung_jawab' => $cabangItem['penanggung_jawab'],
                'alamat' => $cabangItem['alamat'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->command->info("Cabang {$cabangNumber}: {$cabang->nama} dibuat");
            
            // Buat 3 gedung untuk setiap cabang
            for ($g = 1; $g <= 3; $g++) {
                $gedung = Gedung::create([
                    'cabang_id' => $cabang->id,
                    'nama' => "Gedung {$g} {$cabang->nama}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $this->command->info("  └─ Gedung {$g}: {$gedung->nama}");
                
                // Buat 5 ruang kelas untuk setiap gedung
                for ($r = 1; $r <= 5; $r++) {
                    $kapasitas = rand(10, 25); // Random kapasitas 10-25
                    
                    RuangKelas::create([
                        'gedung_id' => $gedung->id,
                        'nama' => "Ruang {$r}.{$g}0{$cabangNumber}",
                        'kapasitas' => $kapasitas,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $this->command->info("    └─ Ruang {$r}: Ruang {$r}.{$g}0{$cabangNumber} (Kapasitas: {$kapasitas})");
                }
            }
        }
        
        $this->command->info('=========================================');
        $this->command->info('SEEDER BERHASIL!');
        $this->command->info('Total Cabang: ' . Cabang::count());
        $this->command->info('Total Gedung: ' . Gedung::count());
        $this->command->info('Total Ruang Kelas: ' . RuangKelas::count());
        $this->command->info('=========================================');
    }
}