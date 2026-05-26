<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiLogistik extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'transaksi_logistik';

    // Primary key
    protected $primaryKey = 'id_transaksi';

    public $timestamps = false;

    // Kolom yang bisa diisi
    protected $fillable = [
        'tanggal_transaksi',
        'camp_id_camp',
        'status_transaksi'
    ];

    // Relasi ke tabel detail transaksi (one-to-many)
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksilogistik_id_transaksi','id_transaksi');
    }

    // Relasi ke tabel camp (many-to-one)
    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_id_camp', 'id_camp');
    }
}
