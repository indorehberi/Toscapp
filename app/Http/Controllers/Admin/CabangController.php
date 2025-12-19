<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    public function index()
    {
        $cabang = Cabang::withCount('gedung')->orderBy('nama')->get();
        return view('admin.cabang.index', compact('cabang'));
    }

    public function create()
    {
        return view('admin.cabang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'penanggung_jawab' => 'required|string|max:100',
            'alamat' => 'required|string',
        ]);

        Cabang::create($request->all());

        return redirect()->route('admin.cabang.index')
            ->with('success', 'Cabang berhasil ditambahkan!');
    }

    public function show(Cabang $cabang)
    {
        $cabang->load('gedung.ruangKelas');
        return view('admin.cabang.show', compact('cabang'));
    }

    public function edit(Cabang $cabang)
    {
        return view('admin.cabang.edit', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'penanggung_jawab' => 'required|string|max:100',
            'alamat' => 'required|string',
        ]);

        $cabang->update($request->all());

        return redirect()->route('admin.cabang.index')
            ->with('success', 'Cabang berhasil diperbarui!');
    }

    public function destroy(Cabang $cabang)
    {
        $cabang->delete();

        return redirect()->route('admin.cabang.index')
            ->with('success', 'Cabang berhasil dihapus!');
    }
}