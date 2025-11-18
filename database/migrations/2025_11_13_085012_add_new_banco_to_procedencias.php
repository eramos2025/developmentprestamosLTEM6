<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Crear la tabla
        Schema::create('banco_procedencias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique()->nullable();
            $table->string('nombre', 100);
            $table->string('nombre_corto', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Insertar los bancos
        DB::table('banco_procedencias')->insert([
            [
                'codigo' => '058',
                'nombre' => 'ALFIN BANCO',
                'nombre_corto' => 'ALFIN',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '011',
                'nombre' => 'BANCO CONTINENTAL',
                'nombre_corto' => 'BBVA',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '063',
                'nombre' => 'BANCO DE CRÉDITO E INVERSIONES',
                'nombre_corto' => 'BCI',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '023',
                'nombre' => 'BANCO DE COMERCIO',
                'nombre_corto' => 'BANCOM',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '002',
                'nombre' => 'BANCO DE CRÉDITO DEL PERÚ',
                'nombre_corto' => 'BCP',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '018',
                'nombre' => 'BANCO DE LA NACIÓN',
                'nombre_corto' => 'NACION',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '054',
                'nombre' => 'BANCO FALABELLA',
                'nombre_corto' => 'FALABELLA',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '053',
                'nombre' => 'BANCO GNB PERÚ',
                'nombre_corto' => 'GNB',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '038',
                'nombre' => 'BANCO INTERAMERICANO DE FINANZAS',
                'nombre_corto' => 'BANBIF',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '003',
                'nombre' => 'BANCO INTERBANK',
                'nombre_corto' => 'INTERBANK',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '033',
                'nombre' => 'BANCO PICHINCHA',
                'nombre_corto' => 'PICHINCHA',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '055',
                'nombre' => 'BANCO RIPLEY',
                'nombre_corto' => 'RIPLEY',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '056',
                'nombre' => 'BANCO SANTANDER PERÚ',
                'nombre_corto' => 'SANTANDER',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '007',
                'nombre' => 'CITIBANK PERÚ',
                'nombre_corto' => 'CITIBANK',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '091',
                'nombre' => 'BANCO COMPARTAMOS',
                'nombre_corto' => 'COMPARTAMOS',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '060',
                'nombre' => 'BANCO ICBC',
                'nombre_corto' => 'ICBC',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '049',
                'nombre' => 'MIBANCO',
                'nombre_corto' => 'MIBANCO',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => '009',
                'nombre' => 'SCOTIABANK PERÚ',
                'nombre_corto' => 'SCOTIABANK',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banco_procedencias');
    }
};