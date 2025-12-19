<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role !== 'siswa') {
            abort(403, 'Hanya siswa yang boleh mengakses halaman ini.');
        }

        // Ambil kelas siswa
        $kelasSiswa = Kelas::whereHas('siswa', function($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with([
                'mapel',
                'guru',
                'cabang',
                'ruangKelas',
                'jenjang'
            ])
            ->where('is_active', true)
            ->orderBy('nama_kelas')
            ->get();

        $kelasCount = $kelasSiswa->count();

        // Filter kelas hari ini (KAMIS)
        $hariIni = date('l'); // "Thursday"
        $hariIndo = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ][$hariIni] ?? $hariIni; // "Kamis"

        $kelasHariIni = $kelasSiswa->filter(function($kelas) use ($hariIndo) {
            if (is_array($kelas->hari)) {
                return in_array($hariIndo, $kelas->hari);
            }
            return $kelas->hari == $hariIndo;
        });

        return view('siswa.dashboard', compact(
            'user',
            'kelasSiswa',
            'kelasCount',
            'kelasHariIni'
        ));
    }
}