<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\IbuHamil;
use PDF;

class IbuHamilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cek role user login
        if (auth()->user()->role === 'petugas') {
            // Petugas melihat semua data
           $ibuHamil = IbuHamil::with('user')->get();
        } else {
            // Warga hanya melihat data miliknya sendiri
           $ibuHamil = IbuHamil::with('user')
                        ->where('user_id', auth()->id())
                        ->get();
        }

        return view('ibu_hamil.index', compact('ibuHamil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'warga')->orderBy('name')->get();
        return view('ibu_hamil.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_lengkap'  => 'required|string|max:255',
            'no_kk'         => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'kehamilan_ke'  => 'required|integer|min:1',
            'tanggal_hamil' => 'required|date',
            'alamat'        => 'required|string|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_ibu'), $filename);
            $data['foto'] = $filename;
        }

        IbuHamil::create($data);

        return redirect()->route('ibu_hamil.index')->with('success', 'Data Ibu Hamil berhasil disimpan.');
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
        $ibuHamil = IbuHamil::findOrFail($id);
        $users = User::where('role', 'warga')->orderBy('name')->get();
        return view('ibu_hamil.edit', compact('ibuHamil', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_lengkap'  => 'required|string|max:255',
            'no_kk'         => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'kehamilan_ke'  => 'required|integer|min:1',
            'tanggal_hamil' => 'required|date',
            'alamat'        => 'required|string|max:255',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $ibuHamil = IbuHamil::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($ibuHamil->foto && file_exists(public_path('uploads/foto_ibu/' . $ibuHamil->foto))) {
                unlink(public_path('uploads/foto_ibu/' . $ibuHamil->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_ibu'), $filename);
            $data['foto'] = $filename;
        }

        $ibuHamil->update($data);

        return redirect()->route('ibu_hamil.index')->with('success', 'Data Ibu Hamil berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ibuHamil = IbuHamil::findOrFail($id);
        $ibuHamil->delete();

        return redirect()->route('ibu_hamil.index')->with('success', 'Data Ibu Hamil berhasil dihapus.');
    }

    public function exportPdf()
    {
        if (auth()->user()->role === 'petugas') {
            $ibuHamil = IbuHamil::with('user')->get();
        } else {
            $ibuHamil = IbuHamil::with('user')->where('user_id', auth()->id())->get();
        }

        $pdf = PDF::loadView('ibu_hamil.pdf', compact('ibuHamil'))->setPaper('A4', 'landscape');

        return $pdf->download('data_ibu_hamil.pdf');
    }

    public function exportSinglePdf($id)
    {
        $ibuHamil = IbuHamil::with('user')->findOrFail($id);

        // Cegah akses warga ke data milik orang lain
        if (auth()->user()->role === 'warga' && $ibuHamil->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        $pdf = PDF::loadView('ibu_hamil.single_pdf', compact('ibuHamil'))->setPaper('A4');

        $nama = str_replace(' ', '_', strtolower($ibuHamil->nama_lengkap));
        return $pdf->download("ibu_hamil_{$nama}.pdf");
    }
}
