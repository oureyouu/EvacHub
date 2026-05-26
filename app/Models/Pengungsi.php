<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengungsi extends Model
{
    use HasFactory;

    protected $table = 'pengungsi';
    protected $primaryKey = 'id_pengungsi';
    
    // Nonaktifkan timestamps
    public $timestamps = false;

    protected $fillable = [
        'nama_pengungsi',
        'jenis_kelamin_pengungsi',
        'nik_pengungsi',
        'usia_pengungsi',
        'alamat_pengungsi',
        'kondisi_kesehatan_pengungsi',
        'tanggal_mengungsi',
        'camp_id_camp',
        'bencana_id_bencana'
    ];

    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_id_camp');
    }

    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'bencana_id_bencana');
    }
}
