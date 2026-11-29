@props(['tono' => 'primary', 'posicion' => 'derecha'])

{{--
    Mancha de color grande y muy desenfocada, puesta detrás del
    contenido de una sección (la sección que la usa necesita
    `relative isolate overflow-hidden`). Rompe la monotonía de franjas
    blancas/e360-surface planas sin tocar la paleta: usa los mismos
    tintes ya definidos (--e360-*-tint) a baja opacidad.
--}}
@php
    $tonos = [
        'primary' => 'bg-e360-primary-tint',
        'secondary' => 'bg-e360-secondary-tint',
        'accent' => 'bg-e360-accent-tint',
    ];

    $posiciones = [
        'derecha' => '-right-24 top-1/4',
        'izquierda' => '-left-24 top-1/3',
        'arriba' => 'left-1/2 -top-24 -translate-x-1/2',
    ];
@endphp

<div
    aria-hidden="true"
    class="pointer-events-none absolute -z-10 h-[26rem] w-[26rem] rounded-full opacity-60 blur-3xl {{ $tonos[$tono] ?? $tonos['primary'] }} {{ $posiciones[$posicion] ?? $posiciones['derecha'] }}"
></div>
