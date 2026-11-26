<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'merek',
        'jumlah',
        'kondisi_fisik',
        'lokasi_penempatan',
    ];
}