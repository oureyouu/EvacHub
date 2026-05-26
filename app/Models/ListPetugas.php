<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListPetugas extends Model
{
    use HasFactory;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $fillable = [
        'id_user',
        'nama_user',
        'email_user',
        'nomortelepon_user',
        'alamat_user',
        'nik_user',
        'tanggal_lahir_user',
        'jenis_kelamin_user',
        'camp_id_camp',
        'status_pengajuan',
    ];
    public $timestamps = false;

    // Define the relationship with the Camp model
    public function camp()
    {
        return $this->belongsTo(DaftarCamp::class, 'camp_id_camp', 'id_camp');
    }
}
