<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('catalogos')->truncate();
        //
        $data = [
            // === FRECUENCIA ===
            ['id_key' => 1, 'atributo' => 'frecuencia', 'value' => 'diario',     'descripcion' => null, 'flag_activo' => 0],
            ['id_key' => 2, 'atributo' => 'frecuencia', 'value' => 'semanal',    'descripcion' => null, 'flag_activo' => 0],
            ['id_key' => 3, 'atributo' => 'frecuencia', 'value' => 'quincenal',  'descripcion' => null, 'flag_activo' => 0],
            ['id_key' => 4, 'atributo' => 'frecuencia', 'value' => 'mensual',    'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 5, 'atributo' => 'frecuencia', 'value' => 'bimestral',  'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 6, 'atributo' => 'frecuencia', 'value' => 'trimestral', 'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 7, 'atributo' => 'frecuencia', 'value' => 'semestral',  'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 8, 'atributo' => 'frecuencia', 'value' => 'anual',      'descripcion' => null, 'flag_activo' => 1],

            // === MÉTODO DE CÁLCULO ===
            ['id_key' => 1, 'atributo' => 'metodo_calculo', 'value' => 'Cuota Fija',       'descripcion' => 'Método Francés',            'flag_activo' => 1],
            ['id_key' => 2, 'atributo' => 'metodo_calculo', 'value' => 'Cuota Americano',  'descripcion' => 'Método Americano Inglés',    'flag_activo' => 1],

            // === ESTADO DEL PRÉSTAMO ===
            ['id_key' => 1, 'atributo' => 'estado_prestamo', 'value' => 'pendiente', 'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 2, 'atributo' => 'estado_prestamo', 'value' => 'activo',     'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 3, 'atributo' => 'estado_prestamo', 'value' => 'moroso',     'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 4, 'atributo' => 'estado_prestamo', 'value' => 'cancelado',  'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 5, 'atributo' => 'estado_prestamo', 'value' => 'anulado',    'descripcion' => null, 'flag_activo' => 1],

            // === TIPO DE PAGO ===
            ['id_key' => 1, 'atributo' => 'tipo_pago', 'value' => 'completo',      'descripcion' => null,                                   'flag_activo' => 1],
            ['id_key' => 2, 'atributo' => 'tipo_pago', 'value' => 'parcial',        'descripcion' => null,                                   'flag_activo' => 1],
            ['id_key' => 3, 'atributo' => 'tipo_pago', 'value' => 'solo_interes',   'descripcion' => null,                                   'flag_activo' => 1],
            ['id_key' => 4, 'atributo' => 'tipo_pago', 'value' => 'solo_mora',      'descripcion' => null,                                   'flag_activo' => 1],
            ['id_key' => 5, 'atributo' => 'tipo_pago', 'value' => 'reprogramado',   'descripcion' => null,                                   'flag_activo' => 1],
            ['id_key' => 6, 'atributo' => 'tipo_pago', 'value' => 'prepago',        'descripcion' => 'Importante para pagos anticipados',    'flag_activo' => 1],

            // === ESTADO DEL PAGO ===
            ['id_key' => 1, 'atributo' => 'estado_pago', 'value' => 'pendiente', 'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 2, 'atributo' => 'estado_pago', 'value' => 'pagado',    'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 3, 'atributo' => 'estado_pago', 'value' => 'exonerado', 'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 4, 'atributo' => 'estado_pago', 'value' => 'anulado',   'descripcion' => null, 'flag_activo' => 1],
            ['id_key' => 5, 'atributo' => 'estado_pago', 'value' => 'reversado', 'descripcion' => null, 'flag_activo' => 1],
        ];

        DB::table('catalogos')->insert($data);
    }
}
