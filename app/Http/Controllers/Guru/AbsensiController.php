<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Display a listing of kelas yang diampu untuk absensi.
     */
    public function index()
    {
        // Ambil guru yang login
        $guru = Auth::user();
        
        // Ambil kelas yang diampu oleh guru ini
        $kelas = Kelas::whereHas('guru', function($query) use ($guru) {
            $query->where('users.id', $guru->id);
        })
        ->with(['mapel', 'jenjang', 'siswa'])
        ->aktif()
        ->get();
        
        return view('guru.absensi.index', compact('kelas'));
    }

    /**
     * Show the form for creating absensi for a kelas.
     */
    public function create(Kelas $kelas)
    {
        // Cek apakah guru mengampu kelas ini
        $guru = Auth::user();
        if (!$kelas->guru->contains($guru->id)) {
            abort(403, 'Anda tidak mengampu kelas ini.');
        }
        
        // Cek apakah sudah ada pertemuan aktif hari ini
        $pertemuanAktif = $kelas->pertemuanAktif();
        
        if (!$pertemuanAktif) {
            // Buat pertemuan baru
            $pertemuanAktif = $kelas->buatPertemuan();
        }
        
        // Load siswa dan absensi mereka
        $pertemuanAktif->load(['absensi.siswa']);
        
        return view('guru.absensi.create', compact('kelas', 'pertemuanAktif'));
    }

    /**
     * Store absensi for a kelas.
     */
    public function store(Request $request, Kelas $kelas)
    {
        // Cek apakah guru mengampu kelas ini
        $guru = Auth::user();
        if (!$kelas->guru->contains($guru->id)) {
            abort(403, 'Anda tidak mengampu kelas ini.');
        }
        
        $request->validate([
            'pertemuan_id' => 'required|exists:pertemuan,id',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:users,id',
            'absensi.*.hadir' => 'boolean',
            'absensi.*.jam_datang' => 'nullable|date_format:H:i',
            'jam_mulai_aktual' => 'required|date_format:H:i',
        ]);
        
        DB::beginTransaction();
        try {
            // Update jam mulai aktual pertemuan
            $pertemuan = Pertemuan::findOrFail($request->pertemuan_id);
            $pertemuan->update([
                'jam_mulai_aktual' => $request->jam_mulai_aktual,
                'selesai' => true,
            ]);
            
            // Proses absensi
            foreach ($request->absensi as $data) {
                $hadir = $data['hadir'] ?? false;
                $jamDatang = $hadir ? ($data['jam_datang'] ?? null) : null;
                $menitTelat = 0;
                
                // Hitung keterlambatan jika ada jam datang
                if ($hadir && $jamDatang && $kelas->jam_mulai) {
                    $jamMulaiKelas = strtotime($kelas->jam_mulai);
                    $jamDatangSiswa = strtotime($jamDatang);
                    
                    if ($jamDatangSiswa > $jamMulaiKelas) {
                        $menitTelat = round(($jamDatangSiswa - $jamMulaiKelas) / 60);
                    }
                }
                
                // Update atau create absensi
                Absensi::updateOrCreate(
                    [
                        'pertemuan_id' => $pertemuan->id,
                        'siswa_id' => $data['siswa_id']
                    ],
                    [
                        'hadir' => $hadir,
                        'jam_datang' => $jamDatang,
                        'menit_telat' => $menitTelat,
                        'keterangan' => $data['keterangan'] ?? null,
                    ]
                );
            }
            
            DB::commit();
            
            return redirect()->route('guru.absensi.index')
                ->with('success', 'Absensi berhasil disimpan!');
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan absensi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display riwayat absensi for a kelas.
     */
    public function riwayat(Kelas $kelas)
    {
        // Cek apakah guru mengampu kelas ini
        $guru = Auth::user();
        if (!$kelas->guru->contains($guru->id)) {
            abort(403, 'Anda tidak mengampu kelas ini.');
        }
        
        // Load pertemuan dengan absensi
        $pertemuan = $kelas->pertemuan()
            ->with(['absensi.siswa'])
            ->orderBy('tanggal', 'desc')
            ->get();
        
        return view('guru.absensi.riwayat', compact('kelas', 'pertemuan'));
    }
}