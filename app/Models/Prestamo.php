<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Prestamo extends Model
{
    //
    use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'monto_prestamo',
        'tasa_anual',
        'tasa_mensual',
        'tasa_interes',
        'frecuencia_pago',
        'pagos_por_anio',	
        'nro_total_cuotas',
        'fecha_desembolso',
        'fecha_vencimiento',
        'monto_prestamo_total',
        'suma_cuotas',
        'suma_interes',
        'estado'
    ];

    public function cliente()
    {  // Establece la relacion
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function inversionista()
    {  // Establece la relacion
        return $this->belongsTo(Inversionista::class, 'inversionista_id');
    }

}
