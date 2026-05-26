<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CariPengungsi extends Model
{
    use HasFactory;

    protected $table = 'pengungsi';

    protected $primaryKey = 'id_pengungsi'; 

    public $incrementing = false;

    protected $fillable = [
        'id_pengungsi',
        'nama_pengungsi',
        'kondisi_kesehatan_pengungsi',
        'usia_pengungsi',
        'alamat_pengungsi',
        'nik_pengungsi',
        'tanggal_mengungsi',
        'jenis_kelamin_pengungsi',
        'camp_id_camp',
    ];

    public $timestamps = false; // Disable timestamps

}
