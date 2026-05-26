<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    // Define the table name if it differs from 'users'
    protected $table = 'user';

    // Define fillable fields for mass assignment
    protected $fillable = [
        'id_user', 'nama_user', 'email_user', 'nomortelepon_user', 'alamat_user',
        'nik_user', 'tanggal_lahir_user', 'password_user', 'jenis_kelamin_user','camp_id_camp'
    ];

    protected $primaryKey = 'id_user';
    // Disable default Laravel timestamps (if you are not using them)
    public $timestamps = false;

    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_id_camp');
    }
}

