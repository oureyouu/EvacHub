<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLogistik extends Model
{
    use HasFactory;

    protected $table = 'master_logistik';
    protected $primaryKey = 'id_barang';

    public $timestamps = false;

    protected $fillable = [
        'nama_barang',
        'kategori_barang',
        'satuan_barang',
    ];

    // Relasi ke tabel detail transaksi (one-to-many)
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'masterlogistik_id_barang');
    }
}
