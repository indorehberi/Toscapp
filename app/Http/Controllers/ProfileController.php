<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
public function update(ProfileUpdateRequest $request): RedirectResponse
{
    $user = $request->user();
    
    // Update data dasar
    $user->fill($request->safe()->only(['name', 'email']));
    
    // Jika email berubah
    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    // Data tambahan untuk siswa
    if ($user->role === 'siswa') {
        $user->asal_sekolah = $request->input('asal_sekolah', $user->asal_sekolah);
        $user->kelas = $request->input('kelas', $user->kelas);
        $user->no_telp_siswa = $request->input('no_telp_siswa', $user->no_telp_siswa);
        $user->no_telp_ortu = $request->input('no_telp_ortu', $user->no_telp_ortu);
        $user->alamat = $request->input('alamat', $user->alamat);
        $user->pilihan_jenjang = $request->input('pilihan_jenjang', $user->pilihan_jenjang);
    }

    // Data tambahan untuk guru
    if ($user->role === 'guru') {
        $user->pendidikan_terakhir = $request->input('pendidikan_terakhir', $user->pendidikan_terakhir);
        $user->pekerjaan = $request->input('pekerjaan', $user->pekerjaan);
        $user->mapel_bisa_diajar = $request->input('mapel_bisa_diajar', $user->mapel_bisa_diajar);
        
        // Handle array untuk jenjang_bisa_diajar
        if ($request->has('jenjang_bisa_diajar')) {
            $jenjang = is_array($request->jenjang_bisa_diajar) 
                ? implode(',', $request->jenjang_bisa_diajar)
                : $request->jenjang_bisa_diajar;
            $user->jenjang_bisa_diajar = $jenjang;
        }
        
        $user->no_telp = $request->input('no_telp', $user->no_telp);
    }

    // ✅ PERBAIKAN: Password hanya diupdate jika diisi
    if ($request->filled('password') && !empty($request->password)) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // Redirect sesuai role
    if ($user->role === 'siswa') {
        return Redirect::route('siswa.dashboard')->with('success', 'Profil berhasil diperbarui.');
    } elseif ($user->role === 'admin') {
        return Redirect::route('admin.dashboard')->with('success', 'Profil berhasil diperbarui.');
    } elseif ($user->role === 'guru') {
        return Redirect::route('guru.dashboard')->with('success', 'Profil berhasil diperbarui.');
    }

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}