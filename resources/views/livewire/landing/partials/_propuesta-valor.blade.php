<section class="relative isolate overflow-hidden border-t border-e360-border bg-white py-20 sm:py-24" aria-labelledby="propuesta-valor-titulo">
    <x-landing.fondo-decorativo tono="primary" posicion="arriba" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('propuesta_valor.eyebrow', 'Propuesta de valor')" :subtitle="$contenido->texto('propuesta_valor.subtitulo', 'Cuatro principios que sostienen cada uno de nuestros cursos y servicios.')">
            <span id="propuesta-valor-titulo"><x-landing.editable-texto clave="propuesta_valor.titulo" :modo-edicion="$modoEdicion">Lo que nos define</x-landing.editable-texto></span>
        </x-landing.section-title>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($propuestaValor as $indice => $bloque)
                <div wire:key="propuesta-{{ $bloque['id'] }}" wire:ignore.self x-data x-reveal.{{ $indice * 80 }} class="relative">
                    @if ($modoEdicion)
                        <x-landing.elemento-herramientas :id="$bloque['id']" coleccion="propuesta_valor" :es-primero="$indice === 0" :es-ultimo="$indice === count($propuestaValor) - 1" />
                    @endif
                    <x-landing.feature-card :icon="$bloque['icono']" :title="$bloque['titulo']">
                        {{ $bloque['descripcion'] }}
                    </x-landing.feature-card>
                </div>
            @endforeach
        </div>

        @if ($modoEdicion)
            <div class="mt-6 text-center">
                <x-secondary-button type="button" wire:click="editarElemento('propuesta_valor', null)" x-on:click="$dispatch('open-modal', 'editar-elemento-landing')">+ Agregar bloque</x-secondary-button>
            </div>
        @endif
    </div>
</section>
