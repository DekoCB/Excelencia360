<?php

declare(strict_types=1);

use App\Modules\Landing\Models\LandingContenido;
use Illuminate\Database\Migrations\Migration;

/**
 * Migración de datos: agrega las claves de la ficha institucional de
 * Conócenos/Contacto y las del footer (navegación, datos legales,
 * copyright) para que también sean editables -- sin pisar nada (igual
 * criterio que las migraciones de datos anteriores de este módulo).
 */
return new class extends Migration
{
    public function up(): void
    {
        $textos = [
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

        foreach ($textos as $clave => $valor) {
            LandingContenido::query()->firstOrCreate(['clave' => $clave], ['valor' => $valor]);
        }
    }

    public function down(): void
    {
        LandingContenido::query()->where(function ($query) {
            $query->where('clave', 'like', 'contacto.ficha.%')
                ->orWhere('clave', 'like', 'conocenos.ficha.%')
                ->orWhere('clave', 'conocenos.ficha_titulo')
                ->orWhere('clave', 'like', 'footer.nav.%')
                ->orWhere('clave', 'like', 'footer.encabezado_%')
                ->orWhere('clave', 'like', 'footer.info_%')
                ->orWhere('clave', 'like', 'footer.contacto_%')
                ->orWhere('clave', 'footer.copyright')
                ->orWhere('clave', 'footer.pie_legal');
        })->delete();
    }
};
