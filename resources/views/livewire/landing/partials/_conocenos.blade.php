@php
    $ficha = [
        ['icono' => 'building-office-2', 'etiqueta' => 'Razón social', 'clave' => 'conocenos.ficha.razon_social', 'valor' => $institucion['razon_social']],
        ['icono' => 'identification', 'etiqueta' => 'RUC', 'clave' => 'conocenos.ficha.ruc', 'valor' => $institucion['ruc']],
        ['icono' => 'calendar-days', 'etiqueta' => 'Inicio de actividades', 'clave' => 'conocenos.ficha.inicio_actividades', 'valor' => $institucion['inicio_actividades']],
        ['icono' => 'briefcase', 'etiqueta' => 'Actividad', 'clave' => 'conocenos.ficha.actividad', 'valor' => $institucion['actividad']],
        ['icono' => 'map-pin', 'etiqueta' => 'Sede', 'clave' => 'conocenos.ficha.sede', 'valor' => $institucion['direccion'].', '.$institucion['ciudad'].', '.$institucion['pais']],
        ['icono' => 'user-circle', 'etiqueta' => 'Gerente General', 'clave' => 'conocenos.ficha.gerente_general', 'valor' => $institucion['gerente_general']],
    ];
@endphp

<section id="conocenos" class="relative isolate overflow-hidden bg-e360-surface py-20 sm:py-24 lg:py-28" aria-labelledby="conocenos-titulo">
    <x-landing.fondo-decorativo tono="primary" posicion="izquierda" />

    <div class="mx-auto grid max-w-7xl items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
        <div wire:ignore.self x-data x-reveal class="lg:col-span-7">
            <x-landing.section-title :eyebrow="$contenido->texto('conocenos.eyebrow', 'Conócenos')" align="left" :compact="true">
                <span id="conocenos-titulo">{{ mb_strtoupper($institucion['nombre']) }}</span>
            </x-landing.section-title>

            <p class="text-lg leading-relaxed text-e360-text sm:text-xl">
                {{ $institucion['descripcion'] }}
            </p>

            <ul class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($pilares as $indice => $pilar)
                    <li wire:key="pilar-{{ $pilar['id'] }}" @class(['relative flex items-center gap-3 rounded-xl border border-e360-border bg-white px-4 py-3 text-sm font-medium text-e360-heading transition hover:border-e360-primary/40 hover:shadow-md hover:shadow-e360-primary-deep/5', 'pr-28' => $modoEdicion])>
                        @if ($modoEdicion)
                            <x-landing.elemento-herramientas :id="$pilar['id']" coleccion="pilares" :es-primero="$indice === 0" :es-ultimo="$indice === count($pilares) - 1" />
                        @endif
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-e360-primary-tint text-e360-primary-deep">
                            <x-dynamic-component :component="'heroicon-o-'.$pilar['icono']" class="h-[18px] w-[18px]" aria-hidden="true" />
                        </span>
                        {{ $pilar['titulo'] }}
                    </li>
                @endforeach
            </ul>

            @if ($modoEdicion)
                <div class="mt-3">
                    <x-secondary-button type="button" wire:click="editarElemento('pilares', null)" x-on:click="$dispatch('open-modal', 'editar-elemento-landing')">+ Agregar pilar</x-secondary-button>
                </div>
            @endif

            <div class="mt-8">
                <x-landing.cta-button href="#mision-vision" variant="ghost" icon="arrow-down" size="sm" class="-ml-4"><x-landing.editable-texto clave="conocenos.cta" :modo-edicion="$modoEdicion">Ver misión y visión</x-landing.editable-texto></x-landing.cta-button>
            </div>
        </div>

        <aside wire:ignore.self x-data x-reveal.150 class="lg:col-span-5">
            <div class="rounded-2xl border border-e360-border bg-white p-6 shadow-sm shadow-e360-heading/5 sm:p-8">
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-e360-secondary-dark">
                    <x-heroicon-o-building-office-2 class="h-4 w-4" aria-hidden="true" />
                    <x-landing.editable-texto clave="conocenos.ficha_titulo" :modo-edicion="$modoEdicion">Ficha institucional</x-landing.editable-texto>
                </p>
                <dl class="mt-5 space-y-4">
                    @foreach ($ficha as $dato)
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-e360-secondary-tint text-e360-secondary-dark">
                                <x-dynamic-component :component="'heroicon-o-'.$dato['icono']" class="h-5 w-5" aria-hidden="true" />
                            </span>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-e360-muted">{{ $dato['etiqueta'] }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-e360-heading"><x-landing.editable-texto :clave="$dato['clave']" :valor="$dato['valor']" :modo-edicion="$modoEdicion" /></dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>
        </aside>
    </div>
</section>
