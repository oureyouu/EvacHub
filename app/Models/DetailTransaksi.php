<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'detail_transaksi';

    // Tidak perlu primary key karena menggunakan composite key
    public $incrementing = false;

    public $timestamps = False;

    // Kolom yang bisa diisi
    protected $fillable = [
        'transaksilogistik_id_transaksi',
        'masterlogistik_id_barang',
        'kuantitas_distribusi'
    ];

    // Relasi ke tabel transaksi logistik (many-to-one)
    public function transaksiLogistik()
    {
        return $this->belongsTo(TransaksiLogistik::class, 'transaksilogistik_id_transaksi');
    }

    // Relasi ke master logistik (many-to-one)
    public function masterLogistik()
    {
        return $this->belongsTo(MasterLogistik::class, 'masterlogistik_id_barang', 'id_barang');
    }
}
