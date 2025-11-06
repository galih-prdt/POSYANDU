<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanBalita extends Model
{
    use HasFactory;
    protected $table = 'pemeriksaan_balita';

    protected $fillable = [
        'balita_id',
        'tanggal_periksa',
        'tinggi_badan',
        'berat_badan',
        'imunisasi',
        'vitamin',
        'keterangan'
    ];

    public function balita()
    {
        return $this->belongsTo(Balita::class);
    }
}
