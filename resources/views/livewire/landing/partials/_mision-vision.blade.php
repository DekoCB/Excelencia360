<section id="mision-vision" class="relative isolate overflow-hidden bg-white py-20 sm:py-24 lg:py-28" aria-labelledby="mision-vision-titulo">
    <x-landing.fondo-decorativo tono="accent" posicion="arriba" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('mision_vision.eyebrow', 'Nuestro rumbo')" :subtitle="$contenido->texto('mision_vision.subtitulo', 'Hacia dónde vamos y cómo lo hacemos.')">
            <span id="mision-vision-titulo"><x-landing.editable-texto clave="mision_vision.titulo" :modo-edicion="$modoEdicion">Misión y visión</x-landing.editable-texto></span>
        </x-landing.section-title>

        <div class="mx-auto grid max-w-5xl grid-cols-1 gap-6 lg:grid-cols-2">
            <div wire:ignore.self x-data x-reveal>
                <x-landing.mission-vision kind="mision" title="Misión"><x-landing.editable-texto clave="mision_vision.mision" :modo-edicion="$modoEdicion" :valor="$institucion['mision']" /></x-landing.mission-vision>
            </div>
            <div wire:ignore.self x-data x-reveal.120>
                <x-landing.mission-vision kind="vision" title="Visión"><x-landing.editable-texto clave="mision_vision.vision" :modo-edicion="$modoEdicion" :valor="$institucion['vision']" /></x-landing.mission-vision>
            </div>
        </div>
    </div>
</section>
