<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IbuHamil extends Model
{
    use HasFactory;
    protected $table = 'ibu_hamil';
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'no_kk',
        'tanggal_lahir',
        'kehamilan_ke',
        'tanggal_hamil',
        'alamat',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanIbuHamil::class);
    }

}
