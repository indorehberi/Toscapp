<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;

// Import Admin Management Controllers
use App\Http\Controllers\Admin\JenjangController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\CabangController;
use App\Http\Controllers\Admin\KelasPaketController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;

// Import Guru Controllers
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role.redirect'])->group(function () {
    // ============================================
    // DASHBOARD UTAMA SETIAP ROLE
    // ============================================
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
    
    Route::get('/profile', 'App\Http\Controllers\ProfileController@edit')->name('profile.edit');
    Route::patch('/profile', 'App\Http\Controllers\ProfileController@update')->name('profile.update');
    Route::delete('/profile', 'App\Http\Controllers\ProfileController@destroy')->name('profile.destroy');

    
    // Tambahkan di routes/web.php (sebelum atau sesudah route yang ada)
Route::get('/debug-kelas-hari', function() {
    $user = auth()->user();
    
    if (!$user) {
        return "Silakan login dulu";
    }
    
    echo "<h3>Debug Kelas Hari Ini</h3>";
    echo "User: " . $user->name . " (" . $user->role . ")<br>";
    echo "Hari Inggris: " . date('l') . "<br>";
    echo "Hari Indonesia: " . [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu'
    ][date('l')] . "<br><br>";
    
    // Ambil kelas siswa
    $kelasSiswa = \App\Models\Kelas::whereHas('siswa', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })
        ->with(['mapel', 'guru'])
        ->where('is_active', true)
        ->get();
    
    echo "<h4>Kelas Anda (" . $kelasSiswa->count() . "):</h4>";
    
    foreach($kelasSiswa as $kelas) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin:5px;'>";
        echo "<strong>" . $kelas->nama_kelas . "</strong><br>";
        
        echo "Hari: ";
        if (is_array($kelas->hari)) {
            echo implode(', ', $kelas->hari);
            echo "<br>Array values: ";
            foreach($kelas->hari as $h) {
                echo "'" . $h . "' ";
            }
        } else {
            echo $kelas->hari;
        }
        
        echo "<br>Jam: " . $kelas->jam_mulai . " - " . $kelas->jam_selesai;
        echo "<br>Mapel: ";
        foreach($kelas->mapel as $mapel) {
            echo $mapel->nama . " ";
        }
        echo "</div>";
    }
    
    // Cek apakah ada kelas hari ini
    $hariInggris = date('l');
    $hariIndo = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu'
    ][$hariInggris];
    
    echo "<h4>Filter Kelas Hari Ini (" . $hariInggris . "/" . $hariIndo . "):</h4>";
    
    $kelasHariIni = $kelasSiswa->filter(function($kelas) use ($hariInggris, $hariIndo) {
        if (is_array($kelas->hari)) {
            $found = in_array($hariInggris, $kelas->hari) || 
                     in_array($hariIndo, $kelas->hari) ||
                     in_array(strtolower($hariInggris), $kelas->hari) ||
                     in_array(strtolower($hariIndo), $kelas->hari);
            
            echo "Cek " . $kelas->nama_kelas . ": Array hari = ";
            print_r($kelas->hari);
            echo " -> " . ($found ? "COCOK" : "TIDAK COCOK") . "<br>";
            return $found;
        }
        
        $found = $kelas->hari == $hariInggris || 
                 $kelas->hari == $hariIndo ||
                 $kelas->hari == strtolower($hariInggris) ||
                 $kelas->hari == strtolower($hariIndo);
        
        echo "Cek " . $kelas->nama_kelas . ": String hari = '" . $kelas->hari . "' -> " . ($found ? "COCOK" : "TIDAK COCOK") . "<br>";
        return $found;
    });
    
    echo "<h4>Kelas Hari Ini Ditemukan: " . $kelasHariIni->count() . "</h4>";
    
    return "";
})->middleware('auth');

    
    // ============================================
    // ADMIN MANAGEMENT ROUTES
    // ============================================
    Route::prefix('admin')->name('admin.')->group(function () {
        // Master Data
        Route::resource('jenjang', JenjangController::class);
        Route::resource('mapel', MapelController::class);
        Route::resource('cabang', CabangController::class);
        Route::resource('kelas-paket', KelasPaketController::class);
        
        // User Management
        Route::resource('siswa', SiswaController::class);
        Route::resource('guru', GuruController::class);
    });
    
    // ============================================
    // KELAS MANAGEMENT ROUTES (di luar admin, tapi masih auth)
    // ============================================
    Route::prefix('admin/kelas')->name('admin.kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::get('/create', [KelasController::class, 'create'])->name('create');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::get('/{kelas}', [KelasController::class, 'show'])->name('show');
        Route::get('/{kelas}/edit', [KelasController::class, 'edit'])->name('edit');
        Route::put('/{kelas}', [KelasController::class, 'update'])->name('update');
        Route::delete('/{kelas}', [KelasController::class, 'destroy'])->name('destroy');
    });
    
    // ============================================
    // GURU ROUTES (untuk fitur guru seperti absensi)
    // ============================================
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/absensi', [GuruAbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/{kelas}', [GuruAbsensiController::class, 'create'])->name('absensi.create');
        Route::post('/absensi/{kelas}', [GuruAbsensiController::class, 'store'])->name('absensi.store');
        Route::get('/absensi/riwayat/{kelas}', [GuruAbsensiController::class, 'riwayat'])->name('absensi.riwayat');
    });
});


require __DIR__.'/auth.php';