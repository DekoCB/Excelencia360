<section id="servicios" class="relative isolate overflow-hidden bg-e360-surface py-20 sm:py-24 lg:py-28" aria-labelledby="servicios-titulo">
    <x-landing.fondo-decorativo tono="accent" posicion="izquierda" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('servicios.eyebrow', 'Servicios')" :subtitle="$contenido->texto('servicios.subtitulo', 'Además de los cursos, acompañamos a personas y organizaciones con estos servicios.')">
            <span id="servicios-titulo"><x-landing.editable-texto clave="servicios.titulo" :modo-edicion="$modoEdicion">Nuestros servicios</x-landing.editable-texto></span>
        </x-landing.section-title>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($servicios as $indice => $servicio)
                <div wire:key="servicio-{{ $servicio['id'] }}" wire:ignore.self x-data x-reveal.{{ $indice * 60 }} @class(['relative h-full', 'sm:col-span-2' => $loop->first])>
                    @if ($modoEdicion)
                        <x-landing.elemento-herramientas :id="$servicio['id']" coleccion="servicios" :es-primero="$indice === 0" :es-ultimo="$indice === count($servicios) - 1" />
                    @endif
                    <x-landing.service-card :servicio="$servicio" :featured="$loop->first" />
                </div>
            @endforeach
        </div>

        @if ($modoEdicion)
            <div class="mt-6 text-center">
                <x-secondary-button type="button" wire:click="editarElemento('servicios', null)" x-on:click="$dispatch('open-modal', 'editar-elemento-landing')">+ Agregar servicio</x-secondary-button>
            </div>
        @endif
    </div>
</section>
