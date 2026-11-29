@props(['clave', 'valor' => null])

{{--
    Muestra un texto de la landing que vive en landing_contenidos. El
    valor por defecto (el texto de siempre, usado como respaldo si la
    clave todavia no tiene fila en BD) viene del slot para texto
    literal, o del prop `valor` cuando el default es dinámico (evita
    escapar dos veces un `{{ }}` puesto dentro del slot).
--}}
{{ app(\App\Modules\Landing\Services\LandingContenidoService::class)->texto($clave, $valor ?? trim($slot)) }}
