<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanIbuHamil extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_ibu_hamil';

    protected $fillable = [
        'ibu_hamil_id',
        'tanggal_periksa',
        'usia_kehamilan', // dalam minggu
        'tekanan_darah',
        'detak_jantung',
        'berat_badan',
        'keluhan',
        'catatan'
    ];

    public function ibuHamil()
    {
        return $this->belongsTo(IbuHamil::class, 'ibu_hamil_id');
    }
}
