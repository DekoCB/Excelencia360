<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * De quién es ese celular adicional (ej. "Papá", "Trabajo", "Casa") --
 * antes era solo un número suelto, sin forma de saber a quién pertenece.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estudiante_telefonos', function (Blueprint $table) {
            $table->string('descripcion', 50)->nullable()->after('numero');
        });
    }

    public function down(): void
    {
        Schema::table('estudiante_telefonos', function (Blueprint $table) {
            $table->dropColumn('descripcion');
        });
    }
};
