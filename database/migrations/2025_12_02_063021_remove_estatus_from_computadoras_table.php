<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('computadoras', function (Blueprint $table) {
            if (Schema::hasColumn('computadoras', 'estatus')) {
                $table->dropColumn('estatus');
            }
        });
    }

    public function down(): void
    {
        Schema::table('computadoras', function (Blueprint $table) {
            $table->string('estatus')->default('Activo');
        });
    }
};
