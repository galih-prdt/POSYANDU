<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemeriksaanLansia;
use App\Models\Lansia;
use PDF;

class PemeriksaanLansiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pemeriksaanLansia = PemeriksaanLansia::with('lansia')->get();
        return view('pemeriksaan_lansia.index', compact('pemeriksaanLansia'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lansia = Lansia::all();
        return view('pemeriksaan_lansia.create', compact('lansia'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lansia_id' => 'required|exists:lansia,id',
            'tanggal_periksa' => 'required|date',
            'tekanan_darah' => 'nullable|string|max:50',
            'gula_darah' => 'nullable|string|max:50',
            'keluhan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:255',
        ]);

        PemeriksaanLansia::create($request->all());

        return redirect()->route('pemeriksaan_lansia.index')->with('success', 'Pemeriksaan lansia berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pemeriksaanLansia = PemeriksaanLansia::findOrFail($id);
        $lansia = Lansia::all();
        return view('pemeriksaan_lansia.edit', compact('pemeriksaanLansia', 'lansia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'lansia_id' => 'required|exists:lansia,id',
            'tanggal_periksa' => 'required|date',
            'tekanan_darah' => 'nullable|string|max:50',
            'gula_darah' => 'nullable|string|max:50',
            'keluhan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:255',
        ]);

        $pemeriksaanLansia = PemeriksaanLansia::findOrFail($id);
        $pemeriksaanLansia->update($request->all());

        return redirect()->route('pemeriksaan_lansia.index')->with('success', 'Pemeriksaan lansia berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemeriksaanLansia = PemeriksaanLansia::findOrFail($id);
        $pemeriksaanLansia->delete();

        return redirect()->route('pemeriksaan_lansia.index')->with('success', 'Pemeriksaan lansia berhasil dihapus.');
    }
    public function exportPdf()
    {
        $pemeriksaanLansia = PemeriksaanLansia::with('lansia')->get();

        $pdf = PDF::loadView('pemeriksaan_lansia.pdf', compact('pemeriksaanLansia'))
                ->setPaper('A4', 'landscape');

        return $pdf->download('pemeriksaan_lansia.pdf');
    }

    public function exportSinglePdf($id)
    {
        $data = PemeriksaanLansia::with('lansia')->findOrFail($id);

        $pdf = PDF::loadView('pemeriksaan_lansia.single_pdf', compact('data'))
                ->setPaper('A4', 'portrait');

        return $pdf->download('pemeriksaan_lansia_' . $data->id . '.pdf');
    }

}
