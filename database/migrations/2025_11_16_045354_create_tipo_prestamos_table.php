<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipo_prestamos', function (Blueprint $table) {
            $table->id();


            $table->string('nombre');
            $table->text('descripcion')->nullable();

            // Condiciones financieras generales
            $table->decimal('tasa_anual', 6, 2)->default(0);      // 0.36 = 36%
            $table->decimal('tasa_mensual', 6, 2)->default(0);    // 0.03 = 3%

            $table->enum('frecuencia_pago', [
                'diario',
                'semanal',
                'quincenal',
                'mensual',
                'bimestral',
                'trimestral',
                'semestral',
                'anual'
            ])->default('mensual');

            $table->unsignedTinyInteger('pagos_por_anio')->default(12); // ej: mensual = 12
            $table->unsignedTinyInteger('plazo_anios')->default(1);
            $table->unsignedTinyInteger('nro_total_cuotas')->default(12);

            // Método de cálculo
            $table->enum('metodo_calculo', [
                'Cuota Fija',    // Metodo Frances
                'Cuota Americano'   // Metodo Americano Ingles -> interés + capital final
            ])->default('Cuota Fija');

            // Otros cargos del producto
            $table->decimal('cargo_admin', 6, 2)->default(0);
            $table->decimal('gastos', 6, 2)->default(0);
            $table->decimal('comision', 6, 2)->default(0);

            // Auditoría
            $table->unsignedBigInteger('id_usuario_creador')->nullable();
            $table->unsignedBigInteger('id_usuario_modificador')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_prestamos');
    }
};
