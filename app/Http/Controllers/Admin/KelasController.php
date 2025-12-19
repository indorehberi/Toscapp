<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Cabang;
use App\Models\Gedung;
use App\Models\RuangKelas;
use App\Models\Jenjang;
use App\Models\Mapel;
use App\Models\User;

class KelasController extends Controller
{
    /**
     * List kelas
     */
    public function index()
    {
        $kelas = Kelas::with([
                'cabang',
                'gedung',
                'ruangKelas',
                'jenjang',
                'guru',
                'siswa',
                'mapel' // ✅ TAMBAHKAN INI
            ])
            ->orderBy('is_active', 'desc')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    /**
     * Form create kelas
     */
public function create()
{
    $cabang  = Cabang::with(['gedung.ruangKelas'])->get();
    $jenjang = Jenjang::all();
    $mapel   = Mapel::all();
    $guru    = User::where('role', 'guru')->get();
    
    // Ambil semua siswa untuk JavaScript
    $allSiswa = User::where('role', 'siswa')
        ->select('id', 'name', 'asal_sekolah', 'kelas', 'pilihan_jenjang')
        ->get()
        ->keyBy('id')
        ->toArray();
    
    // Siswa kosong untuk awal (akan difilter client-side)
    $siswa = collect();

    return view('admin.kelas.create', compact(
        'cabang',
        'jenjang',
        'mapel',
        'guru',
        'siswa',
        'allSiswa'  // ✅ KIRIM DATA UNTUK JAVASCRIPT
    ));
}

    /**
     * Store kelas
     */
    public function store(Request $request)
    {
        // 1️⃣ Validasi input
        $validated = $request->validate([
            'nama_kelas'     => 'required|string|max:255',
            'cabang_id'      => 'required|exists:cabang,id',
            'gedung_id'      => 'required|exists:gedung,id',
            'ruang_kelas_id' => 'required|exists:ruang_kelas,id',
            'jenjang_id'     => 'required|exists:jenjang,id',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'hari'           => 'required|array|min:1',
            'hari.*'         => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'max_siswa'      => 'required|integer|min:1|max:20',
            'deskripsi'      => 'nullable|string',
            'is_active'      => 'sometimes|boolean',
            'mapel_id'       => 'required|array|min:1',
            'mapel_id.*'     => 'exists:mapel,id',
            'guru_id'        => 'required|array|min:1',
            'guru_id.*'      => 'exists:users,id', // ✅ PERBAIKI INI
            'siswa_id'       => 'nullable|array',
            'siswa_id.*'     => 'exists:users,id',
        ]);

        try {
            // 2️⃣ Simpan kelas
            $kelas = Kelas::create([
                'nama_kelas'     => $validated['nama_kelas'],
                'cabang_id'      => $validated['cabang_id'],
                'gedung_id'      => $validated['gedung_id'],
                'ruang_kelas_id' => $validated['ruang_kelas_id'],
                'jenjang_id'     => $validated['jenjang_id'],
                'jam_mulai'      => $validated['jam_mulai'],
                'jam_selesai'    => $validated['jam_selesai'],
                'hari'           => $validated['hari'],
                'max_siswa'      => $validated['max_siswa'],
                'deskripsi'      => $validated['deskripsi'] ?? null,
                'is_active'      => $request->has('is_active') ? true : false,
            ]);

            // 3️⃣ Attach mapel (many-to-many)
            $kelas->mapel()->attach($validated['mapel_id']);

            // 4️⃣ Attach guru (many-to-many)
            $kelas->guru()->attach($validated['guru_id']);

            // 5️⃣ Attach siswa jika ada
            if (isset($validated['siswa_id'])) {
                $kelas->siswa()->attach($validated['siswa_id']);
            }

            // 6️⃣ Berhasil
            return redirect()->route('admin.kelas.index')
                            ->with('success', 'Kelas berhasil dibuat beserta mapel & guru.');

        } catch (\Throwable $e) {
            // 7️⃣ Jika gagal
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show detail kelas
     */
    public function show($id)
    {
        $kelas = Kelas::with([
            'cabang',
            'gedung',
            'ruangKelas',
            'jenjang',
            'guru',
            'siswa',
            'mapel'
        ])->findOrFail($id);

        return view('admin.kelas.show', compact('kelas'));
    }

    /**
     * Form edit kelas
     */
/**
 * Form edit kelas
 */
public function edit($id)
{
    $kelas = Kelas::with(['mapel', 'guru', 'siswa', 'jenjang'])->findOrFail($id);
    $cabang  = Cabang::with(['gedung.ruangKelas'])->get();
    $jenjang = Jenjang::all();
    $mapel   = Mapel::all();
    $guru    = User::where('role', 'guru')->get();
    
    // ✅ FILTER SISWA BERDASARKAN JENJANG KELAS
    $siswa = User::where('role', 'siswa')
        ->when($kelas->jenjang, function($query) use ($kelas) {
            return $query->where('pilihan_jenjang', $kelas->jenjang->nama);
        })
        ->orderBy('name')
        ->get();

    return view('admin.kelas.edit', compact(
        'kelas',
        'cabang',
        'jenjang',
        'mapel',
        'guru',
        'siswa'
    ));
}

    /**
     * Update kelas
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        // 1️⃣ Validasi input
        $validated = $request->validate([
            'nama_kelas'     => 'required|string|max:255',
            'cabang_id'      => 'required|exists:cabang,id',
            'gedung_id'      => 'required|exists:gedung,id',
            'ruang_kelas_id' => 'required|exists:ruang_kelas,id',
            'jenjang_id'     => 'required|exists:jenjang,id',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'hari'           => 'required|array|min:1',
            'hari.*'         => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'max_siswa'      => 'required|integer|min:1|max:20',
            'deskripsi'      => 'nullable|string',
            'is_active'      => 'sometimes|boolean',
            'mapel_id'       => 'required|array|min:1',
            'mapel_id.*'     => 'exists:mapel,id',
            'guru_id'        => 'required|array|min:1',
            'guru_id.*'      => 'exists:users,id',
            'siswa_id'       => 'nullable|array',
            'siswa_id.*'     => 'exists:users,id',
        ]);

        try {
            // 2️⃣ Update kelas
            $kelas->update([
                'nama_kelas'     => $validated['nama_kelas'],
                'cabang_id'      => $validated['cabang_id'],
                'gedung_id'      => $validated['gedung_id'],
                'ruang_kelas_id' => $validated['ruang_kelas_id'],
                'jenjang_id'     => $validated['jenjang_id'],
                'jam_mulai'      => $validated['jam_mulai'],
                'jam_selesai'    => $validated['jam_selesai'],
                'hari'           => $validated['hari'],
                'max_siswa'      => $validated['max_siswa'],
                'deskripsi'      => $validated['deskripsi'] ?? null,
                'is_active'      => $request->has('is_active') ? true : false,
            ]);

            // 3️⃣ Sync mapel (many-to-many)
            $kelas->mapel()->sync($validated['mapel_id']);

            // 4️⃣ Sync guru (many-to-many)
            $kelas->guru()->sync($validated['guru_id']);

            // 5️⃣ Sync siswa jika ada
            if (isset($validated['siswa_id'])) {
                $kelas->siswa()->sync($validated['siswa_id']);
            } else {
                $kelas->siswa()->detach();
            }

            // 6️⃣ Berhasil
            return redirect()->route('admin.kelas.index')
                            ->with('success', 'Kelas berhasil diperbarui.');

        } catch (\Throwable $e) {
            // 7️⃣ Jika gagal
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Hapus kelas
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        try {
            // Detach semua relasi many-to-many sebelum hapus
            $kelas->mapel()->detach();
            $kelas->guru()->detach();
            $kelas->siswa()->detach();
            
            // Hapus kelas
            $kelas->delete();

            return redirect()->route('admin.kelas.index')
                            ->with('success', 'Kelas berhasil dihapus.');

        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Gagal menghapus kelas: ' . $e->getMessage()]);
        }
    }
}