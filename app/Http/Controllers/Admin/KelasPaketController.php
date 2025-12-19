<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelasPaket;
use App\Models\Jenjang;
use Illuminate\Http\Request;

class KelasPaketController extends Controller
{
    public function index()
    {
        $kelasPaket = KelasPaket::with('jenjang')->orderBy('jenjang_id')->orderBy('nama')->get();
        return view('admin.kelas-paket.index', compact('kelasPaket'));
    }

    public function create()
    {
        $jenjang = Jenjang::orderBy('nama')->get();
        return view('admin.kelas-paket.create', compact('jenjang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        KelasPaket::create($request->all());

        return redirect()->route('admin.kelas-paket.index')
            ->with('success', 'Kelas paket berhasil ditambahkan!');
    }

    public function show(KelasPaket $kelasPaket)
    {
        $kelasPaket->load('jenjang');
        return view('admin.kelas-paket.show', compact('kelasPaket'));
    }

public function edit(KelasPaket $kelasPaket)
{
    $jenjang = Jenjang::orderBy('nama')->get();
    return view('admin.kelas-paket.edit', compact('kelasPaket', 'jenjang'));
}

    public function update(Request $request, KelasPaket $kelasPaket)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        $kelasPaket->update($request->all());

        return redirect()->route('admin.kelas-paket.index')
            ->with('success', 'Kelas paket berhasil diperbarui!');
    }

    public function destroy(KelasPaket $kelasPaket)
    {
        $kelasPaket->delete();

        return redirect()->route('admin.kelas-paket.index')
            ->with('success', 'Kelas paket berhasil dihapus!');
    }
}