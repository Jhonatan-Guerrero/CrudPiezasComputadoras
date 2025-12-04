<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Opción con SQL crudo (no requiere doctrine/dbal)
        DB::statement('ALTER TABLE computadoras MODIFY tarjeta_grafica VARCHAR(255) NULL;');
    }

    public function down(): void
    {
        // Revertir por si haces rollback (la vuelve NOT NULL otra vez)
        DB::statement('ALTER TABLE computadoras MODIFY tarjeta_grafica VARCHAR(255) NOT NULL;');
    }
};
