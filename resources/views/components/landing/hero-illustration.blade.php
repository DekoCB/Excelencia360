{{--
    Ilustración del hero: el arco de 360° (turquesa → azul) que se dibuja al
    cargar y termina en el punto naranja, con un anillo que orbita despacio
    alrededor del emblema de la marca -- una tarjeta por cada idea de
    "Propuesta de valor" (dato real de config/institucion.php, no inventado).
    Composición HTML/SVG, sin imágenes ni librerías de animación.
--}}
@php
    $ideas = array_slice(config('institucion.propuesta_valor'), 0, 4);
    $angulos = [0, 90, 180, 270];
@endphp

<div {{ $attributes->class(['relative mx-auto aspect-square w-full max-w-[440px] select-none lg:max-w-[520px]']) }} aria-hidden="true">
    <svg viewBox="0 0 520 520" class="absolute inset-0 h-full w-full" fill="none">
        <defs>
            <linearGradient id="arco-360-degradado" x1="60" y1="120" x2="460" y2="420" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="rgb(var(--e360-primary))" />
                <stop offset="1" stop-color="rgb(var(--e360-secondary))" />
            </linearGradient>
        </defs>
        {{-- Disco de fondo, muy suave, para separar la composición del blanco. --}}
        <circle cx="260" cy="260" r="176" fill="rgb(var(--e360-primary-tint))" />
        {{-- Anillo interior punteado: profundidad, sin peso. --}}
        <circle cx="260" cy="260" r="206" stroke="rgb(var(--e360-secondary) / 0.18)" stroke-width="1.5" stroke-dasharray="3 9" stroke-linecap="round" />
        {{-- Arco principal (se anima con .arco-360, ver app.css). --}}
        <circle cx="260" cy="260" r="236" pathLength="1" stroke="url(#arco-360-degradado)" stroke-width="4" stroke-linecap="round" class="arco-360" />
        {{-- Punto naranja en el extremo del arco (320° desde las 3 en punto, sentido horario). --}}
        <circle cx="440.8" cy="108.3" r="8" fill="rgb(var(--e360-accent))" class="arco-360-punto" />
        <circle cx="440.8" cy="108.3" r="15" stroke="rgb(var(--e360-accent) / 0.25)" stroke-width="2" class="arco-360-punto" />
    </svg>

    {{-- Emblema central, fijo. --}}
    <div class="absolute left-1/2 top-1/2 flex h-28 w-28 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-e360-border bg-white shadow-[0_24px_60px_-24px_rgb(var(--e360-heading)/0.35)] sm:h-32 sm:w-32">
        <x-landing.marca-360 :dot="false" class="h-14 w-14 text-e360-primary-deep sm:h-16 sm:w-16" />
    </div>

    {{-- Anillo orbital: 4 tarjetas con las ideas de la propuesta de valor.
         El centrado (estático) y el giro (animado) van en nodos
         distintos -- combinarlos en el mismo elemento hace que el
         navegador interpole mal la traslación durante la animación. --}}
    <div class="absolute left-1/2 top-1/2 h-[82%] w-[82%] -translate-x-1/2 -translate-y-1/2">
        <div class="orbita-360 relative h-full w-full">
            @foreach ($ideas as $indice => $idea)
                <div
                    class="absolute left-1/2 top-1/2 h-0 w-0"
                    style="transform: rotate({{ $angulos[$indice] }}deg) translateY(-170px);"
                >
                    <div class="orbita-360-contraria" style="--angulo-inicial: -{{ $angulos[$indice] }}deg">
                        <div class="flex w-[9.5rem] -translate-x-1/2 -translate-y-1/2 items-center gap-2.5 rounded-xl border border-e360-border bg-white px-3 py-2.5 shadow-lg shadow-e360-heading/10">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-e360-primary-tint text-e360-primary-deep">
                                <x-dynamic-component :component="'heroicon-o-'.$idea['icono']" class="h-5 w-5" aria-hidden="true" />
                            </span>
                            <span class="text-xs font-bold leading-snug text-e360-heading">{{ $idea['titulo'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
