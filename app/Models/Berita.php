<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'judul_berita', 'gambar', 'konten_lengkap', 'link', 'admin_id_admin'
    ];

    protected $primaryKey = 'berita_id_berita';

    public $timestamps = false;
}
