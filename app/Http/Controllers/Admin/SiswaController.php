<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KelasPaket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = User::where('role', 'siswa')
                    ->with(['profile', 'kelasPaket'])
                    ->orderBy('name')
                    ->get();
        
        return view('admin.siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelasPaket = KelasPaket::with('jenjang')->orderBy('jenjang_id')->orderBy('nama')->get();
        return view('admin.siswa.create', compact('kelasPaket'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'asal_sekolah' => 'required|string|max:255',
            'kelas_paket_id' => 'required|exists:kelas_paket,id',
            'kelas' => 'required|string|max:50',
            'is_active' => 'boolean',
        ]);

        // Buat user siswa
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'is_active' => $request->is_active ?? false,
            'asal_sekolah' => $request->asal_sekolah,
            'kelas_paket_id' => $request->kelas_paket_id,
            'kelas' => $request->kelas,
        ]);

        // Buat profile siswa
        $user->profile()->create([
            'phone' => $request->phone,
            'address' => $request->address,
            'extra_data' => json_encode([
                'nama_ortu' => $request->nama_ortu,
                'phone_ortu' => $request->phone_ortu,
                'tanggal_daftar' => now()->format('Y-m-d'),
            ])
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $siswa)
    {
        // Pastikan hanya siswa
        if ($siswa->role !== 'siswa') {
            abort(404);
        }
        
        $siswa->load(['profile', 'kelasPaket.jenjang']);
        return view('admin.siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }
        
        $kelasPaket = KelasPaket::with('jenjang')->orderBy('jenjang_id')->orderBy('nama')->get();
        $siswa->load('profile');
        
        return view('admin.siswa.edit', compact('siswa', 'kelasPaket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($siswa->id),
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'asal_sekolah' => 'required|string|max:255',
            'kelas_paket_id' => 'required|exists:kelas_paket,id',
            'kelas' => 'required|string|max:50',
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update user
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active ?? false,
            'asal_sekolah' => $request->asal_sekolah,
            'kelas_paket_id' => $request->kelas_paket_id,
            'kelas' => $request->kelas,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        // Update atau buat profile
        $profileData = [
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($siswa->profile) {
            $siswa->profile->update($profileData);
        } else {
            $siswa->profile()->create($profileData);
        }

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }
}