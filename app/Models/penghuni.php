<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penghuni extends Model
{
        protected $fillable = [
        'nama', 'ktp', 'pekerjaan', 'hp', 'kamar',
        'kd_nama', 'kd_hubungan', 'kd_hp',
    ];
}
