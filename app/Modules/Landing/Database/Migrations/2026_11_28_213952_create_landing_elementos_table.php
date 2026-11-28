<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_elementos', function (Blueprint $table) {
            $table->id();
            $table->string('coleccion');
            $table->unsignedInteger('orden')->default(0);
            $table->string('titulo')->nullable();
            $table->string('subtitulo')->nullable();
            $table->text('cuerpo')->nullable();
            $table->json('datos')->nullable();
            $table->timestamps();

            $table->index(['coleccion', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_elementos');
    }
};
