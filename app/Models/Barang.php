<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'tb_barang';

    protected $primaryKey = 'kode_barang';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'kode_pengadaan',
        'nama_barang',
        'kode_barang',
        'merk',
        'bahan',
        'asal',
        'banyak_barang',
        'harga_satuan',
        'nilai_kontrak'
    ];
}