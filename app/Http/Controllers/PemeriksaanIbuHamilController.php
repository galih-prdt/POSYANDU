<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemeriksaanIbuHamil;
use App\Models\IbuHamil;
use Illuminate\Support\Facades\Auth;
use PDF;

class PemeriksaanIbuHamilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role === 'petugas') {
        // Petugas: semua data
        $pemeriksaanIbuHamil = PemeriksaanIbuHamil::with('ibuHamil')->get();
        } else {
            // Warga: data milik sendiri
            $ibuHamilIds = IbuHamil::where('user_id', auth()->id())->pluck('id');

            $pemeriksaanIbuHamil = PemeriksaanIbuHamil::with('ibuHamil')
                                    ->whereIn('ibu_hamil_id', $ibuHamilIds)
                                    ->get();
        }

        return view('pemeriksaan_ibu_hamil.index', compact('pemeriksaanIbuHamil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ibuHamil = IbuHamil::orderBy('id')->get();
        return view('pemeriksaan_ibu_hamil.create', compact('ibuHamil'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ibu_hamil_id' => 'required|exists:ibu_hamil,id',
            'tanggal_periksa' => 'required|date',
            'usia_kehamilan' => 'required|numeric',
            'tekanan_darah' => 'required|string|max:50',
            'detak_jantung' => 'required|string|max:50',
            'berat_badan' => 'required|numeric',
            'keluhan' => 'nullable|string|max:500',
            'catatan' => 'nullable|string|max:500',
        ]);

        PemeriksaanIbuHamil::create($request->all());

        return redirect()->route('pemeriksaan_ibu_hamil.index')->with('success', 'Pemeriksaan Ibu Hamil berhasil ditambahkan.');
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
        $pemeriksaan = PemeriksaanIbuHamil::findOrFail($id);
        $ibuHamil = IbuHamil::orderBy('id')->get();
        return view('pemeriksaan_ibu_hamil.edit', compact('pemeriksaan', 'ibuHamil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'ibu_hamil_id' => 'required|exists:ibu_hamil,id',
            'tanggal_periksa' => 'required|date',
            'usia_kehamilan' => 'required|numeric',
            'tekanan_darah' => 'required|string|max:50',
            'detak_jantung' => 'required|string|max:50',
            'berat_badan' => 'required|numeric',
            'keluhan' => 'nullable|string|max:500',
            'catatan' => 'nullable|string|max:500',
        ]);

        $pemeriksaan = PemeriksaanIbuHamil::findOrFail($id);
        $pemeriksaan->update($request->all());

        return redirect()->route('pemeriksaan_ibu_hamil.index')->with('success', 'Pemeriksaan Ibu Hamil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemeriksaan = PemeriksaanIbuHamil::findOrFail($id);
        $pemeriksaan->delete();

        return redirect()->route('pemeriksaan_ibu_hamil.index')->with('success', 'Pemeriksaan Ibu Hamil berhasil dihapus.');
    }

    public function exportPdf()
    {
        if (auth()->user()->role === 'petugas') {
            $pemeriksaanIbuHamil = PemeriksaanIbuHamil::with('ibuHamil')->get();
        } else {
            $ibuHamilIds = IbuHamil::where('user_id', auth()->id())->pluck('id');
            $pemeriksaanIbuHamil = PemeriksaanIbuHamil::with('ibuHamil')
                ->whereIn('ibu_hamil_id', $ibuHamilIds)
                ->get();
        }

        $pdf = PDF::loadView('pemeriksaan_ibu_hamil.pdf', compact('pemeriksaanIbuHamil'))
                    ->setPaper('A4', 'landscape');

        return $pdf->download('pemeriksaan_ibu_hamil.pdf');
    }

    public function exportSinglePdf($id)
    {
        $data = PemeriksaanIbuHamil::with('ibuHamil')->findOrFail($id);

        $pdf = PDF::loadView('pemeriksaan_ibu_hamil.single_pdf', compact('data'))
                ->setPaper('A4', 'portrait');

        return $pdf->download('pemeriksaan_ibu_hamil_' . $data->id . '.pdf');
    }
}
