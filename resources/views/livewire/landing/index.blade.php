<?php

use App\Modules\Landing\Services\LandingContenidoService;
use App\Modules\Landing\Services\SolicitudContactoService;
use App\Shared\Support\Institucion;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.landing')] #[Title('EXCELENCIA 360 | Formación y Capacitación')] class extends Component
{
    use WithFileUploads;

    public bool $modoEdicion = false;

    public ?string $editandoClave = null;

    public string $valorEdicion = '';

    public $imagenEdicion = null;

    public string $nombre = '';

    public string $email = '';

    public string $telefono = '';

    public string $asunto = '';

    public string $mensaje = '';

    public bool $enviado = false;

    public bool $errorEnvio = false;

    public function mount(): void
    {
        // "Más información" de un curso o servicio (y la página del curso)
        // llegan con ?asunto=... para dejar el formulario ya preparado.
        $asunto = (string) request()->query('asunto', '');

        if (in_array($asunto, Institucion::asuntosContacto(), true)) {
            $this->asunto = $asunto;
        }
    }

    public function activarModoEdicion(): void
    {
        Gate::authorize('landing.gestionar');

        $this->modoEdicion = true;
    }

    public function desactivarModoEdicion(): void
    {
        $this->modoEdicion = false;
    }

    public function editarTexto(string $clave, LandingContenidoService $contenido): void
    {
        Gate::authorize('landing.gestionar');

        $this->editandoClave = $clave;
        $this->valorEdicion = $contenido->texto($clave);
        $this->imagenEdicion = null;
    }

    public function guardarTexto(LandingContenidoService $contenido): void
    {
        Gate::authorize('landing.gestionar');

        if ($this->editandoClave === null) {
            return;
        }

        $this->validate([
            'valorEdicion' => 'required|string|max:2000',
            'imagenEdicion' => 'nullable|image|max:4096',
        ]);

        $contenido->guardarTexto($this->editandoClave, $this->valorEdicion, $this->imagenEdicion);

        $this->editandoClave = null;
        $this->dispatch('close-modal', 'editar-texto-landing');
    }

    public function enviarMensaje(SolicitudContactoService $service): void
    {
        $this->errorEnvio = false;

        $validado = $this->validate([
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telefono' => 'required|string|max:30',
            'asunto' => ['required', 'string', 'max:150', Rule::in(Institucion::asuntosContacto())],
            'mensaje' => 'required|string|max:2000',
        ]);

        try {
            $service->registrar(
                $validado['nombre'],
                $validado['email'],
                $validado['telefono'],
                $validado['asunto'],
                $validado['mensaje'],
            );
        } catch (\Throwable $excepcion) {
            // El visitante ve un aviso y conserva lo escrito; el detalle va al log.
            report($excepcion);
            $this->errorEnvio = true;

            return;
        }

        $this->reset(['nombre', 'email', 'telefono', 'asunto', 'mensaje']);
        $this->enviado = true;
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'nombre' => 'nombre',
            'email' => 'correo electrónico',
            'telefono' => 'teléfono',
            'asunto' => 'asunto',
            'mensaje' => 'mensaje',
        ];
    }

    public function with(LandingContenidoService $contenido): array
    {
        return [
            'institucion' => config('institucion'),
            'asuntos' => Institucion::asuntosContacto(),
            'contenido' => $contenido,
            'pilares' => $contenido->coleccion('pilares')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
            'propuestaValor' => $contenido->coleccion('propuesta_valor')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
            'valores' => $contenido->coleccion('valores')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
            'servicios' => $contenido->coleccion('servicios')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
            'cursos' => $contenido->coleccion('cursos')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
            'blog' => $contenido->coleccion('blog')->map(fn ($elemento) => $elemento->paraTarjeta())->all(),
        ];
    }
}; ?>

{{--
    Los enlaces "Más información" / "Solicitar información" llevan
    data-asunto: al hacer clic dentro de esta página se elige el asunto en
    el formulario sin recargar y se baja hasta él; sin JavaScript (o desde
    la página de un curso) el href con ?asunto=... hace lo mismo vía mount().
--}}
<div
    x-data
    x-on:click="
        const enlace = $event.target.closest('a[data-asunto]');
        if (! enlace) return;
        $event.preventDefault();
        $wire.set('asunto', enlace.dataset.asunto, false);
        document.getElementById('contacto')?.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        history.replaceState(null, '', '#contacto');
    "
>
    <x-landing.navbar />

    <main id="contenido">
        @include('livewire.landing.partials._hero')
        @include('livewire.landing.partials._propuesta-valor')
        @include('livewire.landing.partials._conocenos')
        @include('livewire.landing.partials._mision-vision')
        @include('livewire.landing.partials._valores')
        @include('livewire.landing.partials._cursos')
        @include('livewire.landing.partials._servicios')
        @include('livewire.landing.partials._blog')
        @include('livewire.landing.partials._contacto')
    </main>

    <x-landing.footer />

    @can('landing.gestionar')
        <div class="fixed bottom-6 right-6 z-40">
            @if ($modoEdicion)
                <button type="button" wire:click="desactivarModoEdicion" class="inline-flex items-center gap-2 rounded-full bg-e360-heading px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-e360-heading/90">
                    <x-heroicon-o-check class="h-4 w-4" aria-hidden="true" />
                    Salir del modo edición
                </button>
            @else
                <button type="button" wire:click="activarModoEdicion" class="inline-flex items-center gap-2 rounded-full bg-e360-primary-deep px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-e360-primary-deeper">
                    <x-heroicon-o-pencil-square class="h-4 w-4" aria-hidden="true" />
                    Editar página
                </button>
            @endif
        </div>

        <x-modal name="editar-texto-landing" max-width="md">
            <form wire:submit="guardarTexto" class="space-y-4 p-6">
                <h2 class="font-brand text-lg font-bold text-e360-heading">Editar texto</h2>

                <div>
                    <x-input-label for="valorEdicion" value="Contenido" />
                    <textarea wire:model="valorEdicion" id="valorEdicion" rows="4" class="mt-1 block w-full rounded-md border-e360-border text-sm text-e360-heading focus:border-e360-primary focus:ring-e360-primary"></textarea>
                    <x-input-error :messages="$errors->get('valorEdicion')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="imagenEdicion" value="Imagen (opcional, solo si este texto va con una imagen propia)" />
                    <input wire:model="imagenEdicion" id="imagenEdicion" type="file" accept="image/*" class="mt-1 block w-full text-sm">
                    <x-input-error :messages="$errors->get('imagenEdicion')" class="mt-1" />
                </div>

                <div class="flex justify-end gap-3">
                    <x-secondary-button type="button" x-on:click="$dispatch('close'); $wire.editandoClave = null">Cancelar</x-secondary-button>
                    <x-primary-button type="submit" wire:loading.attr="disabled" wire:target="guardarTexto">
                        <span wire:loading.remove wire:target="guardarTexto">Guardar</span>
                        <span wire:loading wire:target="guardarTexto">Guardando…</span>
                    </x-primary-button>
                </div>
            </form>
        </x-modal>
    @endcan
</div>
