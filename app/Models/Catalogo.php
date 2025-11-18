<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Catalogo extends Model
{
    //
    protected $fillable = [
        'id_key',
        'atributo',
        'value',
        'descripcion',
        'flag_activo'
    ];
}
