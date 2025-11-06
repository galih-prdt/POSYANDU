<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanLansia extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_lansia';

    protected $fillable = [
        'lansia_id',
        'tanggal_periksa',
        'tekanan_darah',
        'gula_darah',
        'keluhan',
        'catatan',
    ];

    public function lansia()
    {
        return $this->belongsTo(Lansia::class);
    }
}
