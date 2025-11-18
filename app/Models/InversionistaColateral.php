<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class InversionistaColateral extends Model
{
    //
    use HasFactory;

    protected $table = 'inversionista_colaterales';

    protected $fillable = [
        'nombres',
        'inversionista_id',
        'apellidos',
        'email',
        'telefono',
        'relacion'
    ];

    public function inversionista()
    {  // Establece la relacion
        return $this->belongsTo(Inversionista::class, 'inversionista_id');
    }

}
