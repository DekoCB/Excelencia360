<section id="inicio" class="relative isolate overflow-hidden bg-white">
    <x-landing.fondo-decorativo tono="primary" posicion="derecha" />
    <x-landing.fondo-decorativo tono="secondary" posicion="izquierda" />

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-16 pt-12 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8 lg:pb-24 lg:pt-20">
        <div wire:ignore.self x-data x-reveal class="lg:col-span-6">
            <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-e360-primary-deep">
                <x-landing.marca-360 class="h-3.5 w-3.5 shrink-0" />
                <x-landing.editable-texto clave="hero.badge" :modo-edicion="$modoEdicion">Formación y capacitación · Modalidad virtual</x-landing.editable-texto>
            </p>

            <h1 class="mt-5 font-brand text-5xl font-extrabold leading-[1.05] tracking-tight text-e360-heading sm:text-6xl lg:text-[4rem] xl:text-7xl">
                <x-landing.editable-texto clave="hero.titulo" :modo-edicion="$modoEdicion">Educación que impulsa tu futuro</x-landing.editable-texto>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-e360-text">
                <x-landing.editable-texto clave="hero.subtitulo" :modo-edicion="$modoEdicion">Formación y capacitación especializada para desarrollar tus competencias y prepararte para los nuevos desafíos profesionales.</x-landing.editable-texto>
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <x-landing.cta-button href="#cursos" size="lg" icon="arrow-right"><x-landing.editable-texto clave="hero.cta_primario" :modo-edicion="$modoEdicion">Explorar cursos</x-landing.editable-texto></x-landing.cta-button>
                <x-landing.cta-button href="#conocenos" variant="secondary" size="lg"><x-landing.editable-texto clave="hero.cta_secundario" :modo-edicion="$modoEdicion">Conócenos</x-landing.editable-texto></x-landing.cta-button>
            </div>

            <p class="mt-8 flex items-center gap-2 text-sm text-e360-muted">
                <x-heroicon-o-map-pin class="h-4 w-4 shrink-0 text-e360-primary-dark" aria-hidden="true" />
                {{ $institucion['ciudad'] }}, {{ $institucion['pais'] }} · <x-landing.editable-texto clave="hero.pie" :modo-edicion="$modoEdicion">Institución de formación y capacitación</x-landing.editable-texto>
            </p>
        </div>

        <div wire:ignore.self x-data x-reveal.150 class="lg:col-span-6">
            <x-landing.hero-illustration />
        </div>
    </div>
</section>
