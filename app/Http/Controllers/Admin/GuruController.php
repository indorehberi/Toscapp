<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mapel;
use App\Models\Jenjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru = User::where('role', 'guru')
                    ->with(['profile'])
                    ->orderBy('name')
                    ->get();
        
        return view('admin.guru.index', compact('guru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mapel = Mapel::orderBy('nama')->get();
        $jenjang = Jenjang::orderBy('nama')->get();
        
        return view('admin.guru.create', compact('mapel', 'jenjang'));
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
            'pendidikan_terakhir' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'mapel_bisa_diajar' => 'required|array|min:1',
            'mapel_bisa_diajar.*' => 'exists:mapel,id',
            'jenjang_bisa_diajar' => 'required|array|min:1',
            'jenjang_bisa_diajar.*' => 'exists:jenjang,id',
            'is_active' => 'boolean',
        ]);

        // Buat user guru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru',
            'is_active' => $request->is_active ?? false,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'pekerjaan' => $request->pekerjaan,
            'mapel_bisa_diajar' => json_encode($request->mapel_bisa_diajar),
            'jenjang_bisa_diajar' => json_encode($request->jenjang_bisa_diajar),
        ]);

        // Buat profile guru
        $user->profile()->create([
            'phone' => $request->phone,
            'address' => $request->address,
            'extra_data' => json_encode([
                'cv' => $request->cv,
                'pengalaman_kerja' => $request->pengalaman_kerja,
                'tanggal_bergabung' => now()->format('Y-m-d'),
            ])
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Guru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $guru)
    {
        // Pastikan hanya guru
        if ($guru->role !== 'guru') {
            abort(404);
        }
        
        $guru->load(['profile']);
        return view('admin.guru.show', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(404);
        }
        
        $mapel = Mapel::orderBy('nama')->get();
        $jenjang = Jenjang::orderBy('nama')->get();
        $guru->load('profile');
        
        return view('admin.guru.edit', compact('guru', 'mapel', 'jenjang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($guru->id),
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'pendidikan_terakhir' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'mapel_bisa_diajar' => 'required|array|min:1',
            'mapel_bisa_diajar.*' => 'exists:mapel,id',
            'jenjang_bisa_diajar' => 'required|array|min:1',
            'jenjang_bisa_diajar.*' => 'exists:jenjang,id',
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update user
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active ?? false,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'pekerjaan' => $request->pekerjaan,
            'mapel_bisa_diajar' => json_encode($request->mapel_bisa_diajar),
            'jenjang_bisa_diajar' => json_encode($request->jenjang_bisa_diajar),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guru->update($data);

        // Update atau buat profile
        $profileData = [
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($guru->profile) {
            $extraData = $guru->profile->extra_data ? json_decode($guru->profile->extra_data, true) : [];
            $extraData['cv'] = $request->cv;
            $extraData['pengalaman_kerja'] = $request->pengalaman_kerja;
            
            $profileData['extra_data'] = json_encode($extraData);
            $guru->profile->update($profileData);
        } else {
            $profileData['extra_data'] = json_encode([
                'cv' => $request->cv,
                'pengalaman_kerja' => $request->pengalaman_kerja,
                'tanggal_bergabung' => now()->format('Y-m-d'),
            ]);
            $guru->profile()->create($profileData);
        }

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(404);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Guru berhasil dihapus!');
    }
}