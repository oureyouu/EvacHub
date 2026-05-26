<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifPetugas extends Model
{
    use HasFactory;

    protected $table = 'user';

    protected $primaryKey = 'id_user'; // Menetapkan kolom primary key

    public $incrementing = false; // Jika id_user bukan auto-increment, atur ke false

    protected $fillable = [
        'id_user',
        'nama_user',
        'email_user',
        'nomortelepon_user',
        'status_pengajuan',
        'alamat_user',
        'nik_user',
        'tanggal_lahir_user',
        'jenis_kelamin_user',
        'tanggal_verifikasi',
        'camp_id_camp',
    ];

    public $timestamps = false; // Disable timestamps

    protected $casts = [
        'tanggal_verifikasi' => 'date', // Automatically cast to Carbon instance
    ];
}
