<section id="blog" class="relative isolate overflow-hidden bg-white py-20 sm:py-24 lg:py-28" aria-labelledby="blog-titulo">
    <x-landing.fondo-decorativo tono="secondary" posicion="derecha" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('blog.eyebrow', 'Blog')" :subtitle="$contenido->texto('blog.subtitulo', 'Artículos y novedades sobre formación, capacitación y aprendizaje virtual.')">
            <span id="blog-titulo"><x-landing.editable-texto clave="blog.titulo" :modo-edicion="$modoEdicion">Blog</x-landing.editable-texto></span>
        </x-landing.section-title>

        @if ($blog !== [])
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($blog as $indice => $entrada)
                    <div wire:key="blog-{{ $entrada['id'] }}" wire:ignore.self x-data x-reveal.{{ $indice * 80 }} class="relative h-full">
                        @if ($modoEdicion)
                            <x-landing.elemento-herramientas :id="$entrada['id']" coleccion="blog" :es-primero="$indice === 0" :es-ultimo="$indice === count($blog) - 1" />
                        @endif
                        <x-landing.blog-card :entrada="$entrada" />
                    </div>
                @endforeach
            </div>
        @else
            {{-- Estado vacío: todavía no hay publicaciones reales, y no se muestran ficticias. --}}
            <div wire:ignore.self x-data x-reveal class="mx-auto flex max-w-2xl flex-col items-center rounded-2xl border border-dashed border-e360-border bg-e360-surface px-6 py-12 text-center sm:py-16">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-e360-secondary-dark shadow-sm">
                    <x-heroicon-o-newspaper class="h-7 w-7" aria-hidden="true" />
                </span>
                <h3 class="mt-5 font-brand text-xl font-bold text-e360-heading"><x-landing.editable-texto clave="blog.vacio_titulo" :modo-edicion="$modoEdicion">Pronto publicaremos nuestras primeras entradas</x-landing.editable-texto></h3>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-e360-text">
                    <x-landing.editable-texto clave="blog.vacio_texto" :modo-edicion="$modoEdicion">Estamos preparando artículos y novedades. Mientras tanto, puedes conocer nuestros cursos o escribirnos si tienes una consulta.</x-landing.editable-texto>
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <x-landing.cta-button href="#cursos" size="sm"><x-landing.editable-texto clave="blog.vacio_cta_cursos" :modo-edicion="$modoEdicion">Explorar cursos</x-landing.editable-texto></x-landing.cta-button>
                    <x-landing.cta-button href="#contacto" variant="secondary" size="sm"><x-landing.editable-texto clave="blog.vacio_cta_contacto" :modo-edicion="$modoEdicion">Contáctanos</x-landing.editable-texto></x-landing.cta-button>
                </div>
            </div>
        @endif

        @if ($modoEdicion)
            <div class="mt-6 text-center">
                <x-secondary-button type="button" wire:click="editarElemento('blog', null)" x-on:click="$dispatch('open-modal', 'editar-elemento-landing')">+ Agregar publicación</x-secondary-button>
            </div>
        @endif
    </div>
</section>
