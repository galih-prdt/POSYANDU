<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KegiatanPosyandu;

class KegiatanPosyanduController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kegiatanPosyandu = KegiatanPosyandu::orderBy('id')->get();
        return view('kegiatan_posyandu.index', compact('kegiatanPosyandu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kegiatan_posyandu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        KegiatanPosyandu::create($request->all());

        return redirect()->route('kegiatan_posyandu.index')->with('success', 'Kegiatan Posyandu created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kegiatanPosyandu = KegiatanPosyandu::findOrFail($id);
        return view('kegiatan_posyandu.show', compact('kegiatanPosyandu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kegiatanPosyandu = KegiatanPosyandu::findOrFail($id);
        return view('kegiatan_posyandu.edit', compact('kegiatanPosyandu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $kegiatanPosyandu = KegiatanPosyandu::findOrFail($id);
        $kegiatanPosyandu->update($request->all());

        return redirect()->route('kegiatan_posyandu.index')->with('success', 'Kegiatan Posyandu updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kegiatanPosyandu = KegiatanPosyandu::findOrFail($id);
        $kegiatanPosyandu->delete();

        return redirect()->route('kegiatan_posyandu.index')->with('success', 'Kegiatan Posyandu deleted successfully.');
    }
}
