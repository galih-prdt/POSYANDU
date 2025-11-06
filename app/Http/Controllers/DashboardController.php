<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\PemeriksaanBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanLansia;
use App\Models\KegiatanPosyandu;
use App\Models\Lansia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tahun = Carbon::now()->year;

        // Siapkan array label bulan (Jan - Des)
        $bulanLabels = [];
        $jumlahPemeriksaanBalitaBulanan = [];
        $jumlahPemeriksaanIbuHamilBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $bulanLabels[] = Carbon::create()->month($i)->format('M');

            // Pemeriksaan Balita
            if ($user->role === 'petugas') {
                $jumlahBalita = PemeriksaanBalita::whereYear('tanggal_periksa', $tahun)
                                ->whereMonth('tanggal_periksa', $i)
                                ->count();
            } else {
                $balitaUser = Balita::where('user_id', $user->id)->pluck('id');
                $jumlahBalita = PemeriksaanBalita::whereIn('balita_id', $balitaUser)
                                ->whereYear('tanggal_periksa', $tahun)
                                ->whereMonth('tanggal_periksa', $i)
                                ->count();
            }

            $jumlahPemeriksaanBalitaBulanan[] = $jumlahBalita;

            // Pemeriksaan Ibu Hamil
            if ($user->role === 'petugas') {
                $jumlahIbu = PemeriksaanIbuHamil::whereYear('tanggal_periksa', $tahun)
                                ->whereMonth('tanggal_periksa', $i)
                                ->count();
            } else {
                $ibuUser = IbuHamil::where('user_id', $user->id)->pluck('id');
                $jumlahIbu = PemeriksaanIbuHamil::whereIn('ibu_hamil_id', $ibuUser)
                                ->whereYear('tanggal_periksa', $tahun)
                                ->whereMonth('tanggal_periksa', $i)
                                ->count();
            }

            $jumlahPemeriksaanIbuHamilBulanan[] = $jumlahIbu;
        }

        // Kategori Usia
        $usiaLabels = ['0-1 tahun', '1-3 tahun', '3-5 tahun', '>5 tahun'];

        $now = Carbon::now();

        $usia0_1 = Balita::whereBetween('tanggal_lahir', [
            $now->copy()->subYears(1), $now
        ])->count();

        $usia1_3 = Balita::whereBetween('tanggal_lahir', [
            $now->copy()->subYears(3), $now->copy()->subYears(1)
        ])->count();

        $usia3_5 = Balita::whereBetween('tanggal_lahir', [
            $now->copy()->subYears(5), $now->copy()->subYears(3)
        ])->count();

        $usia5plus = Balita::where('tanggal_lahir', '<', $now->copy()->subYears(5))->count();

        $usiaData = [$usia0_1, $usia1_3, $usia3_5, $usia5plus];


        // === Untuk PETUGAS ===
        if ($user->role === 'petugas') {
        return view('dashboard.petugas', [
            'jumlahBalita' => Balita::count(),
            'jumlahIbuHamil' => IbuHamil::count(),
            'jumlahPemeriksaanBalita' => PemeriksaanBalita::count(),
            'jumlahPemeriksaanIbuHamil' => PemeriksaanIbuHamil::count(),
            'jumlahPemeriksaanLansia' => PemeriksaanLansia::count(),
            'jumlahKegiatan' => KegiatanPosyandu::count(),
            'bulan' => $bulanLabels,
            'jumlahPemeriksaan' => $jumlahPemeriksaanBalitaBulanan,
            'jumlahPemeriksaanIbuHamilBulanan' => $jumlahPemeriksaanIbuHamilBulanan,
            'usiaLabels' => $usiaLabels,
            'usiaData' => $usiaData
            ]);
        }


        // === Untuk WARGA ===
        if ($user->role === 'warga') {

            $kegiatan = KegiatanPosyandu::latest()->take(6)->get();
            $balitaUser = Balita::where('user_id', $user->id)->pluck('id');
            $ibuHamilUser = IbuHamil::where('user_id', $user->id)->pluck('id');
            $lansiaUser = Lansia::where('user_id', $user->id)->pluck('id');

           return view('dashboard.warga', [
                'kegiatan' => $kegiatan
            ]);


        }

        // Jika tidak dikenali
        return redirect()->route('login')->with('error', 'Role tidak dikenali.');

    }

    public function pemeriksaanBalita()
    {
        $user = Auth::user();

        // Ambil semua balita milik user
        $balitaUser = Balita::where('user_id', $user->id)->pluck('id');

        // Ambil data pemeriksaan berdasarkan ID balita tersebut
        $pemeriksaanBalita = PemeriksaanBalita::with('balita')
            ->whereIn('balita_id', $balitaUser)
            ->orderBy('tanggal_periksa', 'desc')
            ->get();

        return view('frontend.pemeriksaan.balita', compact('pemeriksaanBalita'));
    }


    public function pemeriksaanIbuHamil()
    {
        $user = Auth::user();
        $ibuHamilUser = IbuHamil::where('user_id', $user->id)->get();

        return view('frontend.pemeriksaan.ibu_hamil', [
            'dataIbuHamil' => $ibuHamilUser
        ]);
    }

    public function pemeriksaanLansia()
    {
        $user = Auth::user();
        $lansiaUser = Lansia::where('user_id', $user->id)->get();

        return view('frontend.pemeriksaan.lansia', [
            'dataLansia' => $lansiaUser
        ]);
    }

}
