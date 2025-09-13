<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksi';

    protected $fillable = [
        'kode_penitipan',
        'id_hewan',
        'nama_hewan',
        'nama_pemilik',
        'no_telp',
        'foto',
        'email',
        'waktu_penitipan',
        'waktu_pengambilan',
        'status',
        'biaya_penitipan',
        'tunai',
        'kembali',
    ];

    public function hitungBiayaTambahan(): int
    {
        $waktuPenitipan = Carbon::parse($this->waktu_penitipan);
        $now            = Carbon::now();

        $selisihHari = max(0, $waktuPenitipan->diffInDays($now, false));
        $tarifPerHari = 50000;

        return $selisihHari < 1
            ? $tarifPerHari
            : $tarifPerHari * $selisihHari;
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'id_hewan');
    }
}
