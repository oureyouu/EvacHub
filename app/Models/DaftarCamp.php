<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarCamp extends Model
{
    use HasFactory;

    protected $table = 'camps';

    protected $primaryKey = 'id_camp'; // Menetapkan kolom primary key

    public $incrementing = true; // Auto-increment for primary key

    protected $fillable = [
        'id_camp',
        'nama_camp',
        'lokasi',
        'status_camp',
        'kapasitas',
        'bencana_id_bencana',
    ];

    public $timestamps = false; // Disable timestamps

    // Optionally, if you want to define a relationship with ListPetugas
    public function petugas()
    {
        return $this->hasMany(ListPetugas::class, 'camp_id_camp', 'id_camp');
    }
}
