<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lansia;
use App\Models\User;
use PDF;


class LansiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lansia = Lansia::with('user')->get();
        return view('lansia.index', compact('lansia'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'warga')->get();
        return view('lansia.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:lansia,nik|max:16',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/lansia'), $filename);
            $data['foto'] = $filename;
        }

        Lansia::create($data);

        return redirect()->route('lansia.index')->with('success', 'Data lansia berhasil ditambahkan.');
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
        $lansia = Lansia::findOrFail($id);
        $users = User::where('role', 'warga')->get();
        return view('lansia.edit', compact('lansia', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:lansia,nik,' . $id . '|max:16',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lansia = Lansia::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($lansia->foto && file_exists(public_path('uploads/lansia/' . $lansia->foto))) {
                unlink(public_path('uploads/lansia/' . $lansia->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/lansia'), $filename);
            $data['foto'] = $filename;
        }

        $lansia->update($data);

        return redirect()->route('lansia.index')->with('success', 'Data lansia berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lansia = Lansia::findOrFail($id);
        $lansia->delete();

        return redirect()->route('lansia.index')->with('success', 'Data lansia berhasil dihapus.');
    }

    public function exportPdf()
    {
        if (auth()->user()->role === 'petugas') {
            $lansia = Lansia::with('user')->get();
        } else {
            $lansia = Lansia::with('user')->where('user_id', auth()->id())->get();
        }

        $pdf = PDF::loadView('lansia.pdf', compact('lansia'))->setPaper('A4', 'landscape');
        return $pdf->download('data_lansia.pdf');
    }

    public function exportSinglePdf($id)
    {
        $lansia = Lansia::with('user')->findOrFail($id);

        $pdf = PDF::loadView('lansia.single_pdf', compact('lansia'))->setPaper('A4');

        $nama = str_replace(' ', '_', strtolower($lansia->nama_lengkap));
        return $pdf->download("lansia_{$nama}.pdf");
    }

}
