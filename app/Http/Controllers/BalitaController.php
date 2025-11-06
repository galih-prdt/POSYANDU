<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Balita;
use PDF;

class BalitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cek role user login
        if (auth()->user()->role === 'petugas') {
            // Petugas melihat semua data
            $balitas = Balita::with('user')->get();
        } else {
            // Warga hanya melihat data miliknya sendiri
            $balitas = Balita::with('user')
                        ->where('user_id', auth()->id())
                        ->get();
        }

        return view('balita.index', compact('balitas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'warga')->orderBy('name')->get();
        return view('balita.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_lengkap'  => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ibu'      => 'required|string|max:255',
            'no_kk'         => 'required|string|max:20',
            'alamat'        => 'required|string|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // max 2MB
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_balita'), $filename);
            $data['foto'] = $filename;
        }

        Balita::create($data);

        return redirect()->route('balita.index')->with('success', 'Data Balita berhasil disimpan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $balita = Balita::with('user')->findOrFail($id);
        return view('balita.show', compact('balita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $balita = Balita::findOrFail($id);
        $users = User::where('role', 'warga')->orderBy('name')->get();
        return view('balita.edit', compact('balita', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_lengkap'  => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ibu'      => 'required|string|max:255',
            'no_kk'         => 'required|string|max:20',
            'alamat'        => 'required|string|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $balita = Balita::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Optional: hapus foto lama
            if ($balita->foto && file_exists(public_path('uploads/foto_balita/' . $balita->foto))) {
                unlink(public_path('uploads/foto_balita/' . $balita->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_balita'), $filename);
            $data['foto'] = $filename;
        }

        $balita->update($data);

        return redirect()->route('balita.index')->with('success', 'Data Balita berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $balita = Balita::findOrFail($id);
        $balita->delete();

        return redirect()->route('balita.index')->with('success', 'Data Balita berhasil dihapus.');
    }
    public function exportPdf()
    {
        if (auth()->user()->role === 'petugas') {
            $balitas = Balita::with('user')->get();
        } else {
            $balitas = Balita::with('user')->where('user_id', auth()->id())->get();
        }

        $pdf = PDF::loadView('balita.pdf', compact('balitas'))->setPaper('A4', 'landscape');

        return $pdf->download('data_balita.pdf');
    }
    public function exportSinglePdf($id)
    {
        $balita = Balita::with('user')->findOrFail($id);

        $pdf = PDF::loadView('balita.single_pdf', compact('balita'))->setPaper('A4');

        $nama = str_replace(' ', '_', strtolower($balita->nama_lengkap));
        return $pdf->download("balita_{$nama}.pdf");
    }
}
