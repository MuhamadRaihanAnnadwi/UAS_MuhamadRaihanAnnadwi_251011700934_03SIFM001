<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaigns';

    protected $primaryKey = 'id_campaign';

    protected $fillable = [
        'gambar',
        'nama_produk',
        'platform',
        'durasi',
        'biaya',
    ];
}
