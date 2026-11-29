<?php

declare(strict_types=1);

use App\Modules\Landing\Models\LandingContenido;
use Illuminate\Database\Migrations\Migration;

/**
 * Migración de datos: agrega las claves de la nueva sección "Cómo
 * funciona" sin pisar nada. LandingContenidoSeeder solo siembra si la
 * tabla está vacía, así que los entornos ya sembrados (local,
 * producción) necesitan esta inserción puntual para tener la sección
 * nueva sin volver a correr el seeder completo.
 */
return new class extends Migration
{
    public function up(): void
    {
        $textos = [
            'como_funciona.eyebrow' => 'Cómo funciona',
            'como_funciona.titulo' => 'Tu camino hacia la certificación',
            'como_funciona.subtitulo' => 'Tres pasos simples para empezar a aprender con nosotros.',
            'como_funciona.paso1_titulo' => 'Explora un curso',
            'como_funciona.paso1_texto' => 'Revisa nuestro catálogo y elige el curso que se ajuste a lo que buscas.',
            'como_funciona.paso2_titulo' => 'Inscríbete',
            'como_funciona.paso2_texto' => 'Escríbenos por el formulario de contacto y te guiamos en tu matrícula.',
            'como_funciona.paso3_titulo' => 'Obtén tu certificación',
            'como_funciona.paso3_texto' => 'Aprende a tu ritmo en la modalidad virtual y certifícate al finalizar.',
        ];

        foreach ($textos as $clave => $valor) {
            LandingContenido::query()->firstOrCreate(['clave' => $clave], ['valor' => $valor]);
        }
    }

    public function down(): void
    {
        LandingContenido::query()->where('clave', 'like', 'como_funciona.%')->delete();
    }
};
