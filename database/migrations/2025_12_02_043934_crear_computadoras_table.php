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
        // Solo crear si NO existe (para evitar el error 1050)
        if (!Schema::hasTable('computadoras')) {
            Schema::create('computadoras', function (Blueprint $table) {
                $table->id();

                // Nombre para identificar la PC en el sistema
                $table->string('nombre_equipo');       // Ej: "PC Gamer Juan"

                // Componentes principales
                $table->string('procesador');          // Ej: "Ryzen 5 5600X"
                $table->string('tarjeta_madre');       // Ej: "B550 Aorus Elite"
                $table->string('memoria_ram');         // Ej: "16GB DDR4 3200MHz"
                $table->string('tarjeta_grafica');     // GPU, Ej: "RTX 3060 12GB"
                $table->string('almacenamiento_principal');           // Ej: "SSD NVMe 1TB"
                $table->string('almacenamiento_secundario')->nullable(); // Opcional
                $table->string('fuente_poder');        // PSU
                $table->string('refrigeracion')->nullable();
                $table->string('gabinete')->nullable();
                $table->string('sistema_operativo')->nullable();

                // 👇 YA NO LLEVAMOS ESTATUS AQUÍ
                // $table->string('estatus')->default('Activo');

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('computadoras');
    }
};
