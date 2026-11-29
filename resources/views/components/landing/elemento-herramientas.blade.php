@props(['id', 'coleccion', 'esPrimero' => false, 'esUltimo' => false])

{{--
    Barra de edición superpuesta a una tarjeta de una lista repetible
    (cursos/servicios/valores/propuesta de valor/blog), visible solo
    con el modo edición de la landing activo.
--}}
<div class="absolute right-2 top-2 z-10 flex items-center gap-0.5 rounded-full bg-white/95 p-1 shadow-sm">
    <button type="button" wire:click="moverElemento({{ $id }}, 'arriba')" @disabled($esPrimero) class="rounded-full p-1.5 text-e360-muted transition hover:bg-e360-surface hover:text-e360-heading disabled:opacity-30" aria-label="Mover arriba">
        <x-heroicon-o-arrow-up class="h-3.5 w-3.5" aria-hidden="true" />
    </button>
    <button type="button" wire:click="moverElemento({{ $id }}, 'abajo')" @disabled($esUltimo) class="rounded-full p-1.5 text-e360-muted transition hover:bg-e360-surface hover:text-e360-heading disabled:opacity-30" aria-label="Mover abajo">
        <x-heroicon-o-arrow-down class="h-3.5 w-3.5" aria-hidden="true" />
    </button>
    <button type="button" wire:click="editarElemento('{{ $coleccion }}', {{ $id }})" x-on:click="$dispatch('open-modal', 'editar-elemento-landing')" class="rounded-full p-1.5 text-e360-secondary-dark transition hover:bg-e360-surface" aria-label="Editar">
        <x-heroicon-o-pencil class="h-3.5 w-3.5" aria-hidden="true" />
    </button>
    <button type="button" x-on:click="$store.confirm.preguntar('¿Eliminar este elemento? No se puede deshacer.', () => $wire.eliminarElemento({{ $id }}), { peligro: true, etiquetaConfirmar: 'Eliminar' })" class="rounded-full p-1.5 text-danger transition hover:bg-e360-surface" aria-label="Eliminar">
        <x-heroicon-o-trash class="h-3.5 w-3.5" aria-hidden="true" />
    </button>
</div>
