@props(['clave', 'valor' => null, 'modoEdicion' => false])

{{--
    Envuelve un texto de la landing que vive en landing_contenidos. El
    valor por defecto (el texto de siempre, usado como respaldo si la
    clave todavia no tiene fila en BD) viene del slot para texto
    literal, o del prop `valor` cuando el default es dinámico (evita
    escapar dos veces un `{{ }}` puesto dentro del slot). Con el modo
    edición activo, se agrega un lápiz que abre el editor de ese
    texto sin salir de la página.

    El lápiz es un <span role="button">, no un <button>: este
    componente se usa también dentro de los CTA (que renderizan un
    <a>), y anidar un <button> dentro de un <a> produce un árbol HTML
    inválido que el navegador reacomoda de forma impredecible --
    exactamente el tipo de problema que rompía el morph de Livewire en
    el intento anterior de este editor.
--}}
@if ($modoEdicion)
    <span class="group/editable relative inline-block rounded outline-dashed outline-1 outline-offset-2 outline-e360-secondary/40">
        {{ app(\App\Modules\Landing\Services\LandingContenidoService::class)->texto($clave, $valor ?? trim($slot)) }}
        <span
            role="button"
            tabindex="0"
            wire:click="editarTexto('{{ $clave }}')"
            wire:key="editar-texto-{{ $clave }}"
            x-on:click="$dispatch('open-modal', 'editar-texto-landing')"
            x-on:keydown.enter="$el.click()"
            class="absolute -right-3 -top-3 inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-e360-secondary text-white opacity-0 shadow-sm transition group-hover/editable:opacity-100 focus-visible:opacity-100"
            aria-label="Editar este texto"
        >
            <x-heroicon-o-pencil class="h-3.5 w-3.5" aria-hidden="true" />
        </span>
    </span>
@else
    {{ app(\App\Modules\Landing\Services\LandingContenidoService::class)->texto($clave, $valor ?? trim($slot)) }}
@endif
