<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokLogistikCamp extends Model
{
    use HasFactory;

    protected $table = 'stok_logistik_camp';

    // Primary key tidak auto-increment
    public $incrementing = false;

    // Nonaktifkan timestamps
    public $timestamps = false;

    protected $fillable = [
        'camp_id_camp',
        'logistikpusat_id_stok_pusat',
        'sisa_stok_camp',
    ];

    // Relasi ke tabel camp (many-to-one)
    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_id_camp', 'id_camp');
    }

    // Relasi ke tabel logistik pusat (many-to-one)
    public function logistikPusat()
    {
        // Relasi foreign key ke 'logistikpusat_id_stok_pusat' yang merujuk ke 'id_stok_pusat' di tabel 'logistik_pusat'
        return $this->belongsTo(LogistikPusat::class, 'logistikpusat_id_stok_pusat', 'id_stok_pusat');
    }
}

