<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemeriksaanBalita;
use App\Models\Balita;
use PDF;

class PemeriksaanBalitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       if (auth()->user()->role === 'petugas') {
        // Petugas bisa lihat semua
        $pemeriksaanBalita = PemeriksaanBalita::with('balita')->get();
        } else {
            // Ambil ID balita milik user (warga)
            $balitaIds = Balita::where('user_id', auth()->id())->pluck('id');

            // Hanya pemeriksaan balita yang dimiliki user
            $pemeriksaanBalita = PemeriksaanBalita::with('balita')
                                    ->whereIn('balita_id', $balitaIds)
                                    ->get();
        }

        return view('pemeriksaan_balita.index', compact('pemeriksaanBalita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $balita = Balita::orderBy('id')->get();
        return view('pemeriksaan_balita.create', compact('balita'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'balita_id' => 'required|exists:balita,id',
            'tanggal_periksa' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'imunisasi' => 'nullable|string|max:255',
            'vitamin' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        PemeriksaanBalita::create($request->all());

        return redirect()->route('pemeriksaan_balita.index')->with('success', 'Pemeriksaan Balita berhasil ditambahkan.');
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
        $pemeriksaan = PemeriksaanBalita::findOrFail($id);
        $balita = Balita::orderBy('id')->get();
        return view('pemeriksaan_balita.edit', compact('pemeriksaan', 'balita'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'balita_id' => 'required|exists:balita,id',
            'tanggal_periksa' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'imunisasi' => 'nullable|string|max:255',
            'vitamin' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $pemeriksaan = PemeriksaanBalita::findOrFail($id);
        $pemeriksaan->update($request->all());

        return redirect()->route('pemeriksaan_balita.index')->with('success', 'Pemeriksaan Balita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemeriksaan = PemeriksaanBalita::findOrFail($id);
        $pemeriksaan->delete();

        return redirect()->route('pemeriksaan_balita.index')->with('success', 'Pemeriksaan Balita berhasil dihapus.');
    }

    public function exportPdf()
    {
        if (auth()->user()->role === 'petugas') {
            $pemeriksaanBalita = PemeriksaanBalita::with('balita')->get();
        } else {
            $balitaIds = Balita::where('user_id', auth()->id())->pluck('id');
            $pemeriksaanBalita = PemeriksaanBalita::with('balita')
                                    ->whereIn('balita_id', $balitaIds)
                                    ->get();
        }

        $pdf = PDF::loadView('pemeriksaan_balita.pdf', compact('pemeriksaanBalita'))->setPaper('A4', 'landscape');
        return $pdf->download('riwayat_pemeriksaan_balita.pdf');
    }

    public function exportSinglePdf($id)
    {
        $data = PemeriksaanBalita::with('balita')->findOrFail($id);

        $pdf = PDF::loadView('pemeriksaan_balita.single_pdf', compact('data'))
                ->setPaper('A4', 'portrait');

        return $pdf->download('pemeriksaan_balita_' . $data->id . '.pdf');
    }
}
