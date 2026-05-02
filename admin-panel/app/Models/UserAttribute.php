<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAttribute extends Model
{
    protected $fillable = [
        'keycloak_user_id',
        'nik',
        'id_pegawai',
        'id_level',
        'id_unit',
    ];
}