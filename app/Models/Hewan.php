<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    use HasFactory;

    protected $table = 'hewan';
    protected $fillable = [
        'jenis_hewan',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_hewan');
    }
}
