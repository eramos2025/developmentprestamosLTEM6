<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TipoPrestamo extends Model
{
    use HasFactory;

    protected $table = 'tipo_prestamos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tasa_anual',
        'tasa_mensual',
        'frecuencia_pago',
        'pagos_por_anio',
        'plazo_anios',
        'nro_total_cuotas',
        'metodo_calculo',
        'cargo_admin',
        'gastos',
        'comision',
        'id_usuario_creador',
        'id_usuario_modificador',
    ];

    protected $casts = [
        'tasa_anual' => 'decimal:2',
        'tasa_mensual' => 'decimal:2',
        'cargo_admin' => 'decimal:2',
        'gastos' => 'decimal:2',
        'comision' => 'decimal:2',
    ];

    // Relaciones
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'tipo_prestamo_id');
    }

    public function usuarioCreador()
    {
        return $this->belongsTo(User::class, 'id_usuario_creador');
    }

    public function usuarioModificador()
    {
        return $this->belongsTo(User::class, 'id_usuario_modificador');
    }

    // Accessors
    public function getTasaAnualPorcentajeAttribute()
    {
        return $this->tasa_anual . '%';
    }

    public function getTasaMensualPorcentajeAttribute()
    {
        return $this->tasa_mensual . '%';
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->whereHas('prestamos', function ($q) {
            $q->whereIn('estado', ['pendiente', 'activo', 'moroso']);
        });
    }

    public function scopePorFrecuencia($query, $frecuencia)
    {
        return $query->where('frecuencia_pago', $frecuencia);
    }

    // Métodos de negocio
    
    /**
     * Calcula la tasa de interés ajustada según la frecuencia de pago
     */
    public function calcularTasaAjustada($frecuencia_pago, $tasaInteres)
    {
        //$tasaMensual = $this->tasa_mensual / 100;
        $tasaMensual = $tasaInteres/100;

        //switch ($this->frecuencia_pago) {
        switch ($frecuencia_pago) {
            case 'diario':
                return $tasaMensual / 30;
            case 'semanal':
                return $tasaMensual / 4;
            case 'quincenal':
                return $tasaMensual / 2;
            case 'mensual':
                return $tasaMensual;
            case 'bimestral':
                return $tasaMensual * 2;
            case 'trimestral':
                return $tasaMensual * 3;
            case 'semestral':
                return $tasaMensual * 6;
            case 'anual':
                return $tasaMensual * 12;
            default:
                return $tasaMensual;
        }
    }

private function calcularFechaPago($fechaInicio, $numeroCuota, $frecuencia)
{

        // Convertir a Carbon si es string
    if (is_string($fechaInicio)) {
        $fechaInicio = Carbon::parse($fechaInicio);
    }

    switch (strtolower($frecuencia)) {
        case 'diario':
            return $fechaInicio->copy()->addDays($numeroCuota);
            
        case 'semanal':
            return $fechaInicio->copy()->addWeeks($numeroCuota);
            
        case 'quincenal':
            return $fechaInicio->copy()->addWeeks($numeroCuota * 2);
            
        case 'mensual':
            return $fechaInicio->copy()->addMonths($numeroCuota);
            
        case 'bimestral':
            return $fechaInicio->copy()->addMonths($numeroCuota * 2);
            
        case 'trimestral':
            return $fechaInicio->copy()->addMonths($numeroCuota * 3);
            
        case 'semestral':
            return $fechaInicio->copy()->addMonths($numeroCuota * 6);
            
        case 'anual':
            return $fechaInicio->copy()->addYears($numeroCuota);
            
        default:
            // Por defecto mensual
            return $fechaInicio->copy()->addMonths($numeroCuota);
    }
}

    /**
     * Calcula la cuota fija según el método francés
     */
    public function calcularCuotaFija($montoPrestamo, $nroCuotas = null, $tipoPrestamo, $frecuenciaPago = 'mensual', $tasaInteres = null)
    {
        $cuotas = $nroCuotas ?? $this->nro_total_cuotas;
        $tasaPeriodo = $this->calcularTasaAjustada($frecuenciaPago, $tasaInteres );

        if ($tasaPeriodo == 0) {
            return $montoPrestamo / $cuotas;
        }


        if ($tipoPrestamo === 'Cuota Fija') {
        // Fórmula del método francés: C = P * [i * (1 + i)^n] / [(1 + i)^n - 1]
        $numerador = $tasaPeriodo * pow(1 + $tasaPeriodo, $cuotas);
        $denominador = pow(1 + $tasaPeriodo, $cuotas) - 1;

            return $montoPrestamo * ($numerador / $denominador);
        } else {
          
            return $montoPrestamo * $tasaPeriodo;
        }
    }

    /**
     * Calcula el total de intereses del préstamo
     */
    public function calcularTotalInteres($montoPrestamo, $nroCuotas = null, $tipoPrestamo, $frecuenciaPago = 'mensual', $tasaInteres = null)
    {
        $cuotas = $nroCuotas ?? $this->nro_total_cuotas;
        
        //if ($this->metodo_calculo === 'Cuota Fija') {
        if ($tipoPrestamo === 'Cuota Fija') {
            $cuota = $this->calcularCuotaFija($montoPrestamo, $cuotas, $tipoPrestamo,$frecuenciaPago,$tasaInteres);
            return ($cuota * $cuotas) - $montoPrestamo;
        } else {
            // Método Americano
            $tasaPeriodo = $this->calcularTasaAjustada($frecuenciaPago, $tasaInteres );
            return $montoPrestamo * $tasaPeriodo * $cuotas;
        }
    }

    /**
     * Calcula el monto total a pagar
     */
    public function calcularMontoTotal($montoPrestamo, $nroCuotas = null, $tipoPrestamo, $frecuenciaPago = 'mensual', $tasaInteres = null)
    {
        $interes = $this->calcularTotalInteres($montoPrestamo, $nroCuotas,$tipoPrestamo, $frecuenciaPago, $tasaInteres);
        return $montoPrestamo + $interes + $this->cargo_admin + $this->gastos + $this->comision;
    }

    /**
     * Genera la tabla de amortización
     */
    public function generarTablaAmortizacion($fechaDesembolso, $montoPrestamo, $nroCuotas = null, $tipoPrestamo, $frecuenciaPago = 'mensual', $tasaInteres = null)
    {
        $cuotas = $nroCuotas ?? $this->nro_total_cuotas;
        $tasaPeriodo = $this->calcularTasaAjustada($frecuenciaPago, $tasaInteres );
        $tabla = [];
        $saldoCapital = $montoPrestamo;

        // Fecha de inicio (puedes usar fecha de desembolso si la tienes)
        $fechaActual = $fechaDesembolso ?? now();
        
        //if ($this->metodo_calculo === 'Cuota Fija') {
        if ($tipoPrestamo === 'Cuota Fija') {
            // Método Francés
            $cuotaFija = $this->calcularCuotaFija($montoPrestamo, $cuotas, $tipoPrestamo,$frecuenciaPago,$tasaInteres);

            for ($i = 1; $i <= $cuotas; $i++) {

                // Calcular fecha de pago según frecuencia
                $fechaPago = $this->calcularFechaPago($fechaActual, $i, $frecuenciaPago);
                $interes = $saldoCapital * $tasaPeriodo;
                $amortizacion = $cuotaFija - $interes;
                $saldoCapital -= $amortizacion;

                // Ajuste de la última cuota por redondeo
                if ($i == $cuotas && $saldoCapital != 0) {
                    $amortizacion += $saldoCapital;
                    $saldoCapital = 0;
                }

                // Calcular nuevo saldo
                $nuevoSaldo = $saldoCapital - $amortizacion;

                $tabla[] = [
                    'nro_cuota' => $i,
                    'fecha_pago' => $fechaPago->format('d/m/Y'),
                    'cuota' => round($cuotaFija, 2),
                    'interes' => round($interes, 2),
                    'amortizacion' => round($amortizacion, 2),
                    //'saldo_capital' => round(max(0, $saldoCapital), 2),
                    'saldo_inicial' => round(max(0, $saldoCapital), 2),
                    'saldo_final' => round($nuevoSaldo, 2),
                ];
            }
        } else {

            // Método Americano
            $interesPeriodo = $montoPrestamo * $tasaPeriodo;

            for ($i = 1; $i <= $cuotas; $i++) {
                if ($i < $cuotas) {

                    // Calcular fecha de pago según frecuencia
                    $fechaPago = $this->calcularFechaPago($fechaActual, $i, $frecuenciaPago);
                    // Solo paga intereses
                    $tabla[] = [
                        'nro_cuota' => $i,
                        'fecha_pago' => $fechaPago->format('d/m/Y'),
                        'cuota' => round($interesPeriodo, 2),
                        'interes' => round($interesPeriodo, 2),
                        'amortizacion' => 0,
                        'saldo_inicial' => $montoPrestamo,
                    ];
                } else {
                    // Calcular fecha de pago según frecuencia
                    $fechaPago = $this->calcularFechaPago($fechaActual, $i, $frecuenciaPago);
                    // Última cuota: interés + capital
                    $tabla[] = [
                        'nro_cuota' => $i,
                        'fecha_pago' => $fechaPago->format('d/m/Y'),
                        'cuota' => round($montoPrestamo + $interesPeriodo, 2),
                        'interes' => round($interesPeriodo, 2),
                        'amortizacion' => $montoPrestamo,
                        'saldo_inicial' => 0,
                    ];
                }
            }
        }

        return $tabla;
    }

    /**
     * Obtiene el nombre de la frecuencia de pago en formato legible
     */
    public function getNombreFrecuenciaAttribute()
    {
        $nombres = [
            'diario' => 'Diario',
            'semanal' => 'Semanal',
            'quincenal' => 'Quincenal',
            'mensual' => 'Mensual',
            'bimestral' => 'Bimestral',
            'trimestral' => 'Trimestral',
            'semestral' => 'Semestral',
            'anual' => 'Anual',
        ];

        return $nombres[$this->frecuencia_pago] ?? $this->frecuencia_pago;
    }
}
