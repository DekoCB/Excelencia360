<section id="como-funciona" class="relative isolate overflow-hidden bg-e360-surface py-20 sm:py-24 lg:py-28" aria-labelledby="como-funciona-titulo">
    <x-landing.fondo-decorativo tono="secondary" posicion="arriba" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('como_funciona.eyebrow', 'Cómo funciona')" :subtitle="$contenido->texto('como_funciona.subtitulo', 'Tres pasos simples para empezar a aprender con nosotros.')">
            <span id="como-funciona-titulo"><x-landing.editable-texto clave="como_funciona.titulo" :modo-edicion="$modoEdicion">Tu camino hacia la certificación</x-landing.editable-texto></span>
        </x-landing.section-title>

        <div class="relative mx-auto mt-4 grid max-w-5xl grid-cols-1 gap-10 sm:grid-cols-3 sm:gap-6">
            <div class="pointer-events-none absolute inset-x-0 top-8 hidden h-px bg-e360-border sm:block" aria-hidden="true"></div>

            @foreach ($pasos as $indice => $paso)
                <div wire:key="paso-{{ $indice }}" wire:ignore.self x-data x-reveal.{{ $indice * 100 }} class="relative flex flex-col items-center text-center sm:items-start sm:text-left">
                    <span class="relative z-10 flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-e360-surface bg-e360-primary-deep font-brand text-xl font-extrabold text-white shadow-lg shadow-e360-primary-deep/20">
                        {{ $indice + 1 }}
                    </span>
                    <h3 class="mt-4 font-brand text-lg font-bold text-e360-heading"><x-landing.editable-texto :clave="$paso['claveTitulo']" :valor="$paso['titulo']" :modo-edicion="$modoEdicion" /></h3>
                    <p class="mt-2 text-sm leading-relaxed text-e360-text"><x-landing.editable-texto :clave="$paso['claveTexto']" :valor="$paso['texto']" :modo-edicion="$modoEdicion" /></p>
                </div>
            @endforeach
        </div>
    </div>
</section>
