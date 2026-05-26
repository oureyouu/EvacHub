<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogistikPusat extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'logistik_pusat';

    // Primary key
    protected $primaryKey = 'id_stok_pusat';

    public $timestamps = false;

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'masterlogistik_id_barang',
        'stok_barang_pusat',
        'tanggal_masuk',
        'tanggal_kadaluarsa'
    ];

    // Relasi ke Master Logistik (many-to-one)
    public function masterLogistik()
    {
        return $this->belongsTo(MasterLogistik::class, 'masterlogistik_id_barang');
    }
}
