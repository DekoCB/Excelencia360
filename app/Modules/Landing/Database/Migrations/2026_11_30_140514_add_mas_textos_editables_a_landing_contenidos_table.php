<?php

declare(strict_types=1);

use App\Modules\Landing\Models\LandingContenido;
use Illuminate\Database\Migrations\Migration;

/**
 * Migración de datos: agrega las claves que faltaban para que "Cómo
 * funciona", los botones del estado vacío del blog, el título del
 * formulario de contacto y la descripción del footer también sean
 * editables desde el modo edición -- sin pisar nada (igual criterio
 * que 2026_11_29_021856_add_como_funciona_a_landing_contenidos_table).
 */
return new class extends Migration
{
    public function up(): void
    {
        $textos = [
            'blog.vacio_cta_cursos' => 'Explorar cursos',
            'blog.vacio_cta_contacto' => 'Contáctanos',
            'contacto.formulario_titulo' => 'Envíanos un mensaje',
            'contacto.formulario_subtitulo' => 'Cuéntanos qué curso o servicio te interesa y te responderemos a la brevedad.',
            'footer.descripcion' => 'Institución de formación y capacitación en diferentes áreas, en modalidad virtual, orientada a una educación de calidad competitiva.',
        ];

        foreach ($textos as $clave => $valor) {
            LandingContenido::query()->firstOrCreate(['clave' => $clave], ['valor' => $valor]);
        }
    }

    public function down(): void
    {
        LandingContenido::query()->whereIn('clave', [
            'blog.vacio_cta_cursos',
            'blog.vacio_cta_contacto',
            'contacto.formulario_titulo',
            'contacto.formulario_subtitulo',
            'footer.descripcion',
        ])->delete();
    }
};
