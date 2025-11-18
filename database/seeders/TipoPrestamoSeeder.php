<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPrestamo;

class TipoPrestamoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $tiposPrestamos = [
            [
                'nombre' => 'Préstamo Mensual',
                'descripcion' => 'Préstamo personal con pagos mensuales y tasa competitiva',
                'tasa_anual' => 36.00,
                'tasa_mensual' => 3.00,
                'frecuencia_pago' => 'mensual',
                'pagos_por_anio' => 12,
                'plazo_anios' => 1,
                'nro_total_cuotas' => 12,
                'metodo_calculo' => 'Cuota Fija',
                'cargo_admin' => 0.00,
                'gastos' => 0.00,
                'comision' => 0.00,
            ],
            [
                'nombre' => 'Préstamo Americano Mensual',
                'descripcion' => 'Préstamo con pago de intereses mensuales y capital al final',
                'tasa_anual' => 39.96,
                'tasa_mensual' => 3.33,
                'frecuencia_pago' => 'mensual',
                'pagos_por_anio' => 1,
                'plazo_anios' => 3,
                'nro_total_cuotas' => 36,
                'metodo_calculo' => 'Cuota Americano',
                'cargo_admin' => 0.00,
                'gastos' => 0.00,
                'comision' => 0.00,
            ],
        ];

        foreach ($tiposPrestamos as $tipo) {
            TipoPrestamo::create($tipo);
        }        
    }
}
