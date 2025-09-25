<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'satuan',
        'stok_awal',
        'stok_sisa',
        'tanggal_masuk',
        'tanggal_exp',
    ];

    public function batchObats()
{
    return $this->hasMany(BatchObat::class);
}

}
