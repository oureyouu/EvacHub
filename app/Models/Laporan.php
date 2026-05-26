<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    // Secara eksplisit menentukan nama tabel
    protected $table = 'laporan_petugas_camp';

    // Mass assignable fields
    protected $fillable = [
        'camp_camp_id',
        'user_user_id',
        'bencana_id_bencana',
        'tanggal_laporan',
        'judul',
        'gambar_laporan',
        'isi_laporan'
    ];

    protected $primaryKey = 'laporan_id';
    // Relasi ke model Camp

    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_user_id');
    }
    
    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_camp_id');
    }
    
    public function bencana()
    {
        return $this->belongsTo(Bencana::class, 'bencana_id_bencana');
    }

    public $timestamps = false;
}
