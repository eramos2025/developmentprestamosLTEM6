<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inversionista extends Model
{

    use HasFactory;

    protected $table = 'inversionistas';

    //FALTABA ESTO:
    protected $fillable = [
        'codigo',  // Campo agregado para código automático
        'nro_documento',
        'nombre',
        'apellido',
        'estado_civil',
        'email',
        'telefono',
        'telefono_ref',
        'direccion',
        'departamento',
        'provincia',
        'distrito',
        'ocupacion',
        //'nro_cuenta_principal',
        'monto_inversion',
        'comentarios',
    ];

    protected $casts = [
        'monto_inversion' => 'decimal:2',
    ];

    // Relación con archivos
    public function archivos()
    {
        return $this->hasMany(InversionistaArchivo::class, 'inversionista_id');
    }

    // Relación con archivos
    public function cuentas()
    {
        return $this->hasMany(InversionistaCuenta::class, 'inversionista_id');
    }

    // ✅ NUEVA: Relación con colaterales
    public function colaterales()
    {
        return $this->hasMany(InversionistaColateral::class, 'inversionista_id');
    }

    // Relación con Prestamos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'inversionista_id');
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }


}
