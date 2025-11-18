<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{

    use HasFactory;

    protected $table = 'clientes';

    //FALTABA ESTO:
    protected $fillable = [
        'codigo',  // Campo agregado para código automático
        'nro_documento',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'telefono_ref',
        'direccion',
        'departamento',
        'provincia',
        'distrito',
        'ocupacion',
        'ing_mensual',
        'comentarios',
    ];

    protected $casts = [
        'ing_mensual' => 'decimal:2',
    ];

    // Relación con archivos
    public function archivos()
    {
        return $this->hasMany(ArchivoCliente::class, 'cliente_id');
    }

    // Relación con Referencias
    public function referencias()
    {
        return $this->hasMany(ClienteReferente::class, 'cliente_id');
    }

    // Relación con Prestamos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'cliente_id');
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

}
