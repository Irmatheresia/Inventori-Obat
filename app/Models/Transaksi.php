<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id',
        'jenis',
        'jumlah',
        'keterangan',
        'tanggal',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
