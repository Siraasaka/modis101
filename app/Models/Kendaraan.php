<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraans';
    protected $fillable = [
        'nup',
        'jenis_kendaraan',
        'merek_kendaraan',
        'nomor_polisi',
        'nomor_rangka',
        'nomor_mesin',
        'tahun_pembuatan',
        'nama_pemilik',
        'pajak_jatuh_tempo',
        'stnk_kadaluarsa',
        'status_kendaraan'
    ];

    protected $casts = [
        'nup' => 'integer',
        'tahun_pembuatan' => 'integer',
        'stnk_kadaluarsa' => 'integer',
        'pajak_jatuh_tempo' => 'date',
    ];

    public function Pinjam()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
