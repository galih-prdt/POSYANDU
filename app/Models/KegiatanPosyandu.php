<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanPosyandu extends Model
{
    use HasFactory;

    protected $table = 'kegitan_posyandu';

    protected $fillable = [
        'nama_kegiatan',
        'tanggal_kegiatan',
        'lokasi',
        'deskripsi',
    ];
}
