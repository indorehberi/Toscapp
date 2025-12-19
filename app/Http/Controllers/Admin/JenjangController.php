<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jenjang;
use Illuminate\Http\Request;

class JenjangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenjang = Jenjang::orderBy('id')->get();
        return view('admin.jenjang.index', compact('jenjang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jenjang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50|unique:jenjang,nama',
        ]);

        Jenjang::create($request->all());

        return redirect()->route('admin.jenjang.index')
            ->with('success', 'Jenjang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jenjang $jenjang)
    {
        return view('admin.jenjang.show', compact('jenjang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jenjang $jenjang)
    {
        return view('admin.jenjang.edit', compact('jenjang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jenjang $jenjang)
    {
        $request->validate([
            'nama' => 'required|string|max:50|unique:jenjang,nama,' . $jenjang->id,
        ]);

        $jenjang->update($request->all());

        return redirect()->route('admin.jenjang.index')
            ->with('success', 'Jenjang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jenjang $jenjang)
    {
        $jenjang->delete();

        return redirect()->route('admin.jenjang.index')
            ->with('success', 'Jenjang berhasil dihapus!');
    }
}