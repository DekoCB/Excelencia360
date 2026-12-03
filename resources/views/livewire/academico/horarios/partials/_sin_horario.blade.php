{{--
    Aviso de cursos cortos sin horario asignado (ver
    HorarioService::cursosCortosSinHorario()) -- se incluye tanto en la
    pestaña Calendario (sub-pestaña "Curso corto") como en la pestaña
    Lista, ya que cualquiera de las dos puede ser la que se use primero.
--}}
<div class="mb-4 rounded-2xl border border-amber-300 bg-amber-50 p-4">
    <div class="flex items-start gap-2">
        <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
        <div class="flex-1">
            <p class="text-sm font-medium text-amber-900">
                {{ $cursosCortosSinHorario->count() === 1 ? 'Hay 1 curso corto sin horario asignado:' : "Hay {$cursosCortosSinHorario->count()} cursos cortos sin horario asignado:" }}
            </p>
            <ul class="mt-2 space-y-1.5">
                @foreach ($cursosCortosSinHorario as $cursoSinHorario)
                    <li class="flex flex-wrap items-center justify-between gap-2 text-sm text-amber-900">
                        <span>{{ $cursoSinHorario->nombre }}</span>
                        @can('academico.gestionar')
                            <button
                                type="button"
                                wire:click="crearHorarioParaCursoCorto({{ $cursoSinHorario->id }})"
                                class="text-xs font-semibold text-amber-800 underline hover:text-amber-950"
                            >Crear horario</button>
                        @endcan
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
