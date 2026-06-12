<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_telepon',
        'tanggal_lahir',
    ];
}
