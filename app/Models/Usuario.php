<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'Usuario';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'Nombres', 'Correo', 'Passwordd'
    ];
}
