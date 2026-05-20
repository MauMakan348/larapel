<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_berita extends Model
{
    protected $table = 'berita';
    protected $filelable = [
        'kategori_id',
        'judul_berita',
        'isi_berita',
        'gambar'
    ]
}
