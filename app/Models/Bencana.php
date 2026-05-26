<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bencana extends Model
{
    use HasFactory;

    protected $table = 'bencana';

    protected $primaryKey = 'id_bencana'; // Specify your primary key

    protected $fillable = [
        'nama_bencana',
        'lokasi',
        'magnitudo',
        'kedalaman',
        'ketinggian',
        'status',
        'tanggal_terjadi',
        'deskripsi',
        'tanggal_selesai',
        'longitude',
        'latitude',
    ];
    public $timestamps = false; // Disable automatic timestamps

    
    // Relasi one-to-many: Satu bencana dapat memiliki banyak camps
    public function camps()
    {
        return $this->hasMany(Camp::class, 'bencana_id_bencana');
    }
}
