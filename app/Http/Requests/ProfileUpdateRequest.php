<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
public function rules(): array
{
    $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ];

    // Field khusus untuk siswa
    if ($this->user()->role === 'siswa') {
        $rules['asal_sekolah'] = ['nullable', 'string', 'max:255'];
        $rules['kelas'] = ['nullable', 'string', 'max:50'];
        $rules['no_telp_siswa'] = ['nullable', 'string', 'max:20'];
        $rules['no_telp_ortu'] = ['nullable', 'string', 'max:20'];
        $rules['alamat'] = ['nullable', 'string', 'max:500'];
        $rules['pilihan_jenjang'] = ['required', 'string', 'in:SD,SMP,SMA,Calistung'];
    }

    // Field khusus untuk guru
    if ($this->user()->role === 'guru') {
        $rules['pendidikan_terakhir'] = ['nullable', 'string', 'max:100'];
        $rules['pekerjaan'] = ['nullable', 'string', 'max:100'];
        $rules['mapel_bisa_diajar'] = ['nullable', 'string', 'max:255'];
        $rules['jenjang_bisa_diajar'] = ['nullable', 'string', 'max:100'];
        $rules['no_telp'] = ['nullable', 'string', 'max:20'];
    }

    return $rules;
}
}