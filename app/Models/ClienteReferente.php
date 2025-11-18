<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ClienteReferente extends Model
{
    //

    use HasFactory;

    protected $table = 'cliente_referentes';

    protected $fillable = [
        'nombres',
        'cliente_id',
        'apellidos',
        'email',
        'telefono',
        'relacion'
    ];

    public function cliente()
    {  // Establece la relacion
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

}
