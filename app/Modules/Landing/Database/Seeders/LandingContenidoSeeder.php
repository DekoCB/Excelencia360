<?php

declare(strict_types=1);

namespace App\Modules\Landing\Database\Seeders;

use App\Modules\Landing\Models\LandingContenido;
use App\Modules\Landing\Models\LandingElemento;
use Illuminate\Database\Seeder;

/**
 * Siembra en landing_contenidos/landing_elementos el contenido que
 * hoy está hardcodeado en los partials de la landing y en
 * config/institucion.php, para que el editor visual (ver backlog del
 * "modo editor") tenga algo que mostrar/editar desde el primer
 * momento, viéndose idéntico a la landing de hoy. Se guarda solo una
 * vez: si ya hay filas, no pisa ediciones reales hechas desde el
 * editor.
 */
class LandingContenidoSeeder extends Seeder
{
    public function run(): void
    {
        // No se chequea "¿hay alguna fila?" porque las migraciones de
        // datos (ej. 2026_11_29_021856_add_como_funciona_...) insertan
        // claves puntuales nuevas antes de que este seeder corra, y
        // eso no debe impedir la siembra completa (sobre todo en
        // tests, que arrancan con la tabla vacía salvo esas claves).
        if (LandingContenido::query()->where('clave', 'hero.titulo')->exists()) {
            return;
        }

        foreach ($this->textos() as $clave => $valor) {
            LandingContenido::query()->firstOrCreate(['clave' => $clave], ['valor' => $valor]);
        }

        foreach ($this->elementos() as $coleccion => $items) {
            foreach ($items as $orden => $item) {
                LandingElemento::query()->create([
                    'coleccion' => $coleccion,
                    'orden' => $orden,
                    ...$item,
                ]);
            }
        }
    }

    /**
     * @return array<string, string>
     */
    private function textos(): array
    {
        return [
            'hero.badge' => 'Formación y capacitación · Modalidad virtual',
            'hero.titulo' => 'Educación que impulsa tu futuro',
            'hero.subtitulo' => 'Formación y capacitación especializada para desarrollar tus competencias y prepararte para los nuevos desafíos profesionales.',
            'hero.cta_primario' => 'Explorar cursos',
            'hero.cta_secundario' => 'Conócenos',
            'hero.pie' => 'Institución de formación y capacitación',

            'como_funciona.eyebrow' => 'Cómo funciona',
            'como_funciona.titulo' => 'Tu camino hacia la certificación',
            'como_funciona.subtitulo' => 'Tres pasos simples para empezar a aprender con nosotros.',
            'como_funciona.paso1_titulo' => 'Explora un curso',
            'como_funciona.paso1_texto' => 'Revisa nuestro catálogo y elige el curso que se ajuste a lo que buscas.',
            'como_funciona.paso2_titulo' => 'Inscríbete',
            'como_funciona.paso2_texto' => 'Escríbenos por el formulario de contacto y te guiamos en tu matrícula.',
            'como_funciona.paso3_titulo' => 'Obtén tu certificación',
            'como_funciona.paso3_texto' => 'Aprende a tu ritmo en la modalidad virtual y certifícate al finalizar.',

            'propuesta_valor.eyebrow' => 'Propuesta de valor',
            'propuesta_valor.subtitulo' => 'Cuatro principios que sostienen cada uno de nuestros cursos y servicios.',
            'propuesta_valor.titulo' => 'Lo que nos define',

            'conocenos.eyebrow' => 'Conócenos',
            'conocenos.cta' => 'Ver misión y visión',

            'mision_vision.eyebrow' => 'Nuestro rumbo',
            'mision_vision.subtitulo' => 'Hacia dónde vamos y cómo lo hacemos.',
            'mision_vision.titulo' => 'Misión y visión',
            'mision_vision.mision' => config('institucion.mision'),
            'mision_vision.vision' => config('institucion.vision'),

            'valores.eyebrow' => 'Valores',
            'valores.subtitulo' => 'Los principios que guían nuestro trabajo con cada estudiante.',
            'valores.titulo' => 'Nuestros valores',

            'cursos.eyebrow' => 'Cursos',
            'cursos.subtitulo' => 'Programas de formación en modalidad virtual, orientados al desarrollo de competencias.',
            'cursos.titulo' => 'Nuestros cursos',

            'servicios.eyebrow' => 'Servicios',
            'servicios.subtitulo' => 'Además de los cursos, acompañamos a personas y organizaciones con estos servicios.',
            'servicios.titulo' => 'Nuestros servicios',

            'blog.eyebrow' => 'Blog',
            'blog.subtitulo' => 'Artículos y novedades sobre formación, capacitación y aprendizaje virtual.',
            'blog.titulo' => 'Blog',
            'blog.vacio_titulo' => 'Pronto publicaremos nuestras primeras entradas',
            'blog.vacio_texto' => 'Estamos preparando artículos y novedades. Mientras tanto, puedes conocer nuestros cursos o escribirnos si tienes una consulta.',
            'blog.vacio_cta_cursos' => 'Explorar cursos',
            'blog.vacio_cta_contacto' => 'Contáctanos',

            'contacto.eyebrow' => 'Contacto',
            'contacto.subtitulo' => '¿Tienes dudas sobre un curso o un servicio? Escríbenos y te respondemos.',
            'contacto.titulo' => 'Contáctanos',
            'contacto.formulario_titulo' => 'Envíanos un mensaje',
            'contacto.formulario_subtitulo' => 'Cuéntanos qué curso o servicio te interesa y te responderemos a la brevedad.',

            'contacto.ficha_titulo' => 'Datos institucionales',
            'contacto.ficha.institucion' => mb_strtoupper(config('institucion.nombre')),
            'contacto.ficha.ruc' => config('institucion.ruc'),
            'contacto.ficha.direccion' => config('institucion.direccion'),
            'contacto.ficha.departamento' => config('institucion.ciudad').', '.config('institucion.pais'),
            'contacto.ficha.gerente_general' => config('institucion.gerente_general'),

            'conocenos.ficha_titulo' => 'Ficha institucional',
            'conocenos.ficha.razon_social' => config('institucion.razon_social'),
            'conocenos.ficha.ruc' => config('institucion.ruc'),
            'conocenos.ficha.inicio_actividades' => config('institucion.inicio_actividades'),
            'conocenos.ficha.actividad' => config('institucion.actividad'),
            'conocenos.ficha.sede' => config('institucion.direccion').', '.config('institucion.ciudad').', '.config('institucion.pais'),
            'conocenos.ficha.gerente_general' => config('institucion.gerente_general'),

            'footer.descripcion' => 'Institución de formación y capacitación en diferentes áreas, en modalidad virtual, orientada a una educación de calidad competitiva.',
            'footer.nav.inicio' => 'Inicio',
            'footer.nav.conocenos' => 'Conócenos',
            'footer.nav.cursos' => 'Cursos',
            'footer.nav.servicios' => 'Servicios',
            'footer.nav.blog' => 'Blog',
            'footer.nav.contacto' => 'Contacto',
            'footer.encabezado_navegacion' => 'Navegación',
            'footer.encabezado_info' => 'Información institucional',
            'footer.encabezado_contacto' => 'Contacto',
            'footer.info_ruc' => 'RUC '.config('institucion.ruc'),
            'footer.info_direccion' => config('institucion.direccion'),
            'footer.info_ciudad_pais' => config('institucion.ciudad').', '.config('institucion.pais'),
            'footer.contacto_escribenos' => 'Escríbenos desde el formulario',
            'footer.contacto_iniciar_sesion' => 'Iniciar sesión',
            'footer.copyright' => config('institucion.nombre').'. Todos los derechos reservados.',
            'footer.pie_legal' => config('institucion.razon_social').' · RUC '.config('institucion.ruc'),
        ];
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    private function elementos(): array
    {
        return [
            'pilares' => [
                ['titulo' => 'Formación en diferentes áreas', 'datos' => ['icono' => 'squares-2x2']],
                ['titulo' => 'Sólida base ética', 'datos' => ['icono' => 'shield-check']],
                ['titulo' => 'Capaces de actuar en el mundo laboral', 'datos' => ['icono' => 'briefcase']],
                ['titulo' => 'Compromiso con el desarrollo del país', 'datos' => ['icono' => 'flag']],
            ],

            'propuesta_valor' => array_map(
                fn (array $b) => ['titulo' => $b['titulo'], 'cuerpo' => $b['descripcion'], 'datos' => ['icono' => $b['icono']]],
                config('institucion.propuesta_valor'),
            ),

            'valores' => array_map(
                fn (array $v) => ['titulo' => $v['nombre'], 'cuerpo' => $v['descripcion'], 'datos' => ['icono' => $v['icono']]],
                config('institucion.valores'),
            ),

            'servicios' => array_map(
                fn (array $s) => ['titulo' => $s['nombre'], 'cuerpo' => $s['descripcion'], 'datos' => ['icono' => $s['icono']]],
                config('institucion.servicios'),
            ),

            'cursos' => array_map(
                fn (array $c) => [
                    'titulo' => $c['nombre'],
                    'subtitulo' => $c['subtitulo'] ?? null,
                    'cuerpo' => $c['descripcion'],
                    'datos' => [
                        'slug' => $c['slug'],
                        'categoria' => $c['categoria'],
                        'icono' => $c['icono'],
                        'modalidad' => $c['modalidad'],
                        'duracion' => $c['duracion'],
                        'precio' => $c['precio'],
                        'certificacion' => $c['certificacion'],
                        'docente' => $c['docente'],
                        'horario' => $c['horario'],
                    ],
                ],
                config('institucion.cursos'),
            ),

            // El blog queda vacío: no existen publicaciones reales todavía
            // (ver config/institucion.php, mismo criterio de hoy).
            'blog' => [],
        ];
    }
}
