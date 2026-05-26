<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camp extends Model
{
    use HasFactory;

    // Define the table associated with the model (optional if it matches the model name in plural form)
    protected $table = 'camps';

    // Primary key
    protected $primaryKey = 'id_camp';

    // Specify the fields that can be mass-assigned
    protected $fillable = [
        'nama_camp',      // Name of the camp
        'lokasi',  // Location of the camp
        'status_camp',    // Status of the camp (e.g., Active, Inactive)
        'kapasitas',   // Capacity of the camp
        'bencana_id_bencana'
    ];

    // Relasi many-to-one: Banyak camps dapat terkait dengan satu bencana
    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'bencana_id_bencana');
    }

    // Relasi ke tabel transaksi logistik (one-to-many)
    public function transaksiLogistik()
    {
        return $this->hasMany(TransaksiLogistik::class, 'camp_id_camp');
    }

}
