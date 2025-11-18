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
        Schema::create('catalogos', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('id_key');            // correlativo por atributo
            $table->string('atributo', 100);              // frecuencia, tipo_pago, etc.
            $table->string('value', 150);                 // diario, mensual, prepago, etc.
            $table->string('descripcion', 255)->nullable();
            $table->boolean('flag_activo')->default(1);   // 1=activo, 0=inactivo

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogos');
    }
};
