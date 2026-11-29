<section id="cursos" class="relative isolate overflow-hidden bg-white py-20 sm:py-24 lg:py-28" aria-labelledby="cursos-titulo">
    <x-landing.fondo-decorativo tono="primary" posicion="derecha" />

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-title :eyebrow="$contenido->texto('cursos.eyebrow', 'Cursos')" :subtitle="$contenido->texto('cursos.subtitulo', 'Programas de formación en modalidad virtual, orientados al desarrollo de competencias.')">
            <span id="cursos-titulo"><x-landing.editable-texto clave="cursos.titulo">Nuestros cursos</x-landing.editable-texto></span>
        </x-landing.section-title>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($cursos as $indice => $curso)
                <div x-data x-reveal.{{ $indice * 80 }} class="h-full">
                    <x-landing.course-card :curso="$curso" />
                </div>
            @endforeach
        </div>
    </div>
</section>
