<?php

namespace Tests\Feature\Landing;

use App\Models\User;
use App\Modules\Identidad\Database\Seeders\RolesAndPermissionsSeeder;
use App\Modules\Landing\Database\Seeders\LandingContenidoSeeder;
use App\Modules\Landing\Models\LandingElemento;
use App\Shared\Enums\RolEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(LandingContenidoSeeder::class);
    }

    public function test_la_pagina_publica_carga_sin_autenticarse_con_la_identidad_de_excelencia_360(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('EXCELENCIA 360 | Formación y Capacitación')
            ->assertSee('Educación que')
            ->assertSee('Explorar cursos')
            ->assertSee('GRUPO EXCELENCIA 360')
            ->assertSee('Tu camino hacia la certificación')
            ->assertSee('Nuestros valores')
            ->assertSee('Nuestros cursos')
            ->assertSee('Nuestros servicios')
            ->assertSee('Contáctanos')
            ->assertSee(config('institucion.ruc'))
            ->assertSee('Todos los derechos reservados');
    }

    public function test_la_pagina_publica_muestra_los_datos_institucionales_sin_rastros_de_ceba(): void
    {
        $respuesta = $this->get('/')->assertOk();

        foreach (config('institucion.cursos') as $curso) {
            $respuesta->assertSee($curso['nombre']);
        }

        foreach (config('institucion.servicios') as $servicio) {
            $respuesta->assertSee($servicio['nombre']);
        }

        foreach (config('institucion.valores') as $valor) {
            $respuesta->assertSee($valor['nombre']);
        }

        $respuesta
            ->assertSee(config('institucion.mision'))
            ->assertSee(config('institucion.vision'))
            ->assertSee(config('institucion.gerente_general'))
            ->assertDontSee('CEBA')
            ->assertDontSee('MINEDU');
    }

    public function test_el_blog_sin_publicaciones_muestra_un_estado_vacio_en_vez_de_contenido_ficticio(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pronto publicaremos nuestras primeras entradas');
    }

    public function test_el_blog_con_publicaciones_las_lista(): void
    {
        LandingElemento::query()->create([
            'coleccion' => 'blog',
            'orden' => 0,
            'titulo' => 'Cómo organizar tu tiempo para estudiar en línea',
            'cuerpo' => 'Consejos para aprovechar la modalidad virtual.',
            'datos' => [
                'categoria' => 'Aprendizaje virtual',
                'fecha' => '2026-09-14',
                'autor' => 'Equipo Excelencia 360',
                'url' => '/blog/organizar-tu-tiempo',
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cómo organizar tu tiempo para estudiar en línea')
            ->assertSee('Leer más')
            ->assertDontSee('Pronto publicaremos');
    }

    public function test_la_pagina_de_un_curso_carga_con_su_titulo_y_su_ficha(): void
    {
        $curso = config('institucion.cursos')[0];

        $this->get(route('landing.curso', $curso['slug']))
            ->assertOk()
            ->assertSee('<title>'.$curso['nombre'].' | '.config('institucion.nombre').'</title>', false)
            ->assertSee($curso['descripcion'])
            ->assertSee('Ficha del curso')
            ->assertSee('Solicitar información')
            ->assertSee('Otros cursos');
    }

    public function test_un_curso_inexistente_devuelve_404(): void
    {
        $this->get('/cursos/curso-que-no-existe')->assertNotFound();
    }

    public function test_el_boton_de_iniciar_sesion_sigue_llevando_al_login(): void
    {
        $this->get('/')->assertSee(route('login'), false);
    }

    public function test_el_menu_incluye_validacion_de_certificados_entre_blog_y_contactanos(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $posBlog = mb_strpos($html, '>Blog<');
        $posValidacion = mb_strpos($html, '>Validación de Certificados<');
        $posContacto = mb_strpos($html, '>Contáctanos<');

        $this->assertNotFalse($posBlog);
        $this->assertNotFalse($posValidacion);
        $this->assertNotFalse($posContacto);
        $this->assertTrue($posBlog < $posValidacion && $posValidacion < $posContacto);

        $this->get('/')->assertSee(route('certificados.verificar'), false);
    }

    public function test_dashboard_sigue_exigiendo_autenticacion(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_un_visitante_anonimo_no_ve_el_boton_de_editar_pagina(): void
    {
        $this->get('/')->assertDontSee('Editar página');
    }

    public function test_un_docente_no_ve_el_boton_de_editar_pagina_ni_puede_activar_el_modo_edicion(): void
    {
        $docente = User::factory()->create();
        $docente->assignRole(RolEnum::DOCENTE->value);

        $this->actingAs($docente)->get('/')->assertDontSee('Editar página');

        $testable = Volt::actingAs($docente)->test('landing.index');
        rescue(fn () => $testable->call('activarModoEdicion'), report: false);

        $testable->assertSet('modoEdicion', false);
    }

    public function test_direccion_puede_activar_el_modo_edicion_y_cambiar_un_texto(): void
    {
        $direccion = User::factory()->create();
        $direccion->assignRole(RolEnum::DIRECCION->value);

        $this->actingAs($direccion)->get('/')->assertSee('Editar página');

        Volt::actingAs($direccion)->test('landing.index')
            ->call('activarModoEdicion')
            ->assertSet('modoEdicion', true)
            ->call('editarTexto', 'hero.titulo')
            ->assertSet('valorEdicion', 'Educación que impulsa tu futuro')
            ->set('valorEdicion', 'Nuevo título de prueba')
            ->call('guardarTexto')
            ->assertSet('editandoClave', null);

        $this->assertDatabaseHas('landing_contenidos', [
            'clave' => 'hero.titulo',
            'valor' => 'Nuevo título de prueba',
        ]);

        $this->get('/')->assertSee('Nuevo título de prueba');
    }

    /**
     * Regresión de un segundo bug encontrado al agregar más secciones
     * editables: una etiqueta `<li>` con `@class(...)` quedó sin su
     * `>` de cierre, lo que hacía que el navegador fusionara TODO lo
     * que venía después (desde Conócenos en adelante) dentro de esa
     * misma etiqueta mal cerrada -- las secciones siguientes ni
     * siquiera llegaban a existir como elementos propios, aunque su
     * texto siguiera presente en el HTML crudo (por eso un simple
     * assertSee no lo detecta: hace falta parsear el HTML de verdad).
     */
    public function test_el_html_en_modo_edicion_queda_bien_formado_y_todas_las_secciones_existen_como_elementos(): void
    {
        $direccion = User::factory()->create();
        $direccion->assignRole(RolEnum::DIRECCION->value);

        $html = Volt::actingAs($direccion)->test('landing.index')
            ->call('activarModoEdicion')
            ->html();

        libxml_use_internal_errors(true);
        $documento = new \DOMDocument;
        $documento->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($documento);

        foreach (['conocenos', 'mision-vision', 'valores', 'cursos', 'servicios', 'blog', 'contacto'] as $idSeccion) {
            $this->assertGreaterThan(
                0,
                $xpath->query("//*[@id=\"{$idSeccion}\"]")->length,
                "La sección #{$idSeccion} debería existir como elemento propio del DOM en modo edición.",
            );
        }

        $this->assertGreaterThan(0, $xpath->query('//footer')->length, 'El footer debería existir como elemento propio del DOM en modo edición.');
    }

    /**
     * Regresión del bug reportado: al activar el modo edición, varias
     * secciones quedaban en blanco. La causa real era que el morph de
     * Livewire reseteaba las clases que la directiva x-reveal le había
     * quitado a cada sección (opacity-0/translate-y-4) en cuanto
     * cualquier parte de la página cambiaba -- se corrigió agregando
     * wire:ignore.self a esos envoltorios, para que Livewire deje de
     * tocar los atributos propios del nodo (sus hijos sí se siguen
     * actualizando con normalidad). Esta prueba confirma que el marcado
     * sigue llevando esa protección.
     */
    public function test_las_secciones_con_x_reveal_llevan_wire_ignore_self_para_no_quedar_en_blanco_al_editar(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/wire:ignore\.self\s+x-data\s+x-reveal/', $html);
    }

    public function test_direccion_puede_agregar_editar_reordenar_y_eliminar_un_curso(): void
    {
        $direccion = User::factory()->create();
        $direccion->assignRole(RolEnum::DIRECCION->value);

        $testable = Volt::actingAs($direccion)->test('landing.index')
            ->call('editarElemento', 'cursos', null)
            ->set('elementoTitulo', 'Curso de prueba')
            ->set('elementoCuerpo', 'Descripción del curso de prueba')
            ->set('elementoDatos.slug', 'curso-de-prueba')
            ->set('elementoDatos.categoria', 'Pruebas')
            ->call('guardarElemento');

        $this->assertDatabaseHas('landing_elementos', [
            'coleccion' => 'cursos',
            'titulo' => 'Curso de prueba',
        ]);

        $nuevo = LandingElemento::query()->where('titulo', 'Curso de prueba')->first();

        $testable->call('editarElemento', 'cursos', $nuevo->id)
            ->assertSet('elementoTitulo', 'Curso de prueba')
            ->set('elementoTitulo', 'Curso de prueba editado')
            ->call('guardarElemento');

        $this->assertDatabaseHas('landing_elementos', [
            'id' => $nuevo->id,
            'titulo' => 'Curso de prueba editado',
        ]);

        $ordenAntesDeMover = LandingElemento::query()->find($nuevo->id)->orden;
        $testable->call('moverElemento', $nuevo->id, 'arriba');
        $this->assertLessThan($ordenAntesDeMover, LandingElemento::query()->find($nuevo->id)->orden);

        $testable->call('eliminarElemento', $nuevo->id);
        $this->assertDatabaseMissing('landing_elementos', ['id' => $nuevo->id]);
    }

    public function test_un_docente_no_puede_agregar_un_curso(): void
    {
        $docente = User::factory()->create();
        $docente->assignRole(RolEnum::DOCENTE->value);

        rescue(fn () => Volt::actingAs($docente)->test('landing.index')
            ->call('editarElemento', 'cursos', null)
            ->set('elementoTitulo', 'Curso intruso')
            ->call('guardarElemento'), report: false);

        $this->assertDatabaseMissing('landing_elementos', ['titulo' => 'Curso intruso']);
    }
}
