<?php

declare(strict_types=1);

namespace App\Modules\Landing\Services;

use App\Modules\Landing\Models\LandingContenido;
use App\Modules\Landing\Models\LandingElemento;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

/**
 * Lectura y escritura del contenido editable de la landing pública
 * (textos/imágenes únicos en LandingContenido, listas repetibles en
 * LandingElemento). La autorización de quién puede escribir vive en
 * el componente que llama a este service (Gate::authorize), igual
 * que en el resto de services del proyecto -- este no la repite.
 */
class LandingContenidoService
{
    public function texto(string $clave, string $porDefecto = ''): string
    {
        $valor = LandingContenido::query()->where('clave', $clave)->value('valor');

        return $valor !== null && $valor !== '' ? $valor : $porDefecto;
    }

    public function imagenUrl(string $clave): ?string
    {
        return LandingContenido::query()->where('clave', $clave)->first()?->getFirstMediaUrl('imagen') ?: null;
    }

    /**
     * @return Collection<int, LandingElemento>
     */
    public function coleccion(string $nombre): Collection
    {
        return LandingElemento::query()
            ->where('coleccion', $nombre)
            ->orderBy('orden')
            ->get();
    }

    public function cursoPorSlug(string $slug): ?LandingElemento
    {
        return LandingElemento::query()
            ->where('coleccion', 'cursos')
            ->whereJsonContains('datos->slug', $slug)
            ->first();
    }

    public function elemento(int $id): LandingElemento
    {
        return LandingElemento::query()->findOrFail($id);
    }

    public function guardarTexto(string $clave, string $valor, ?UploadedFile $imagen = null): void
    {
        $contenido = LandingContenido::query()->firstOrNew(['clave' => $clave]);
        $contenido->valor = $valor;
        $contenido->save();

        if ($imagen) {
            $contenido->addMedia($imagen)->toMediaCollection('imagen');
        }
    }

    /**
     * @param  array<string, mixed>  $campos  titulo/subtitulo/cuerpo/datos del elemento.
     */
    public function guardarElemento(string $coleccion, ?int $id, array $campos, ?UploadedFile $imagen = null): LandingElemento
    {
        if ($id) {
            $elemento = LandingElemento::query()->findOrFail($id);
            $elemento->fill($campos);
        } else {
            $siguienteOrden = 1 + (int) LandingElemento::query()->where('coleccion', $coleccion)->max('orden');
            $elemento = new LandingElemento([...$campos, 'coleccion' => $coleccion, 'orden' => $siguienteOrden]);
        }

        $elemento->save();

        if ($imagen) {
            $elemento->addMedia($imagen)->toMediaCollection('imagen');
        }

        return $elemento;
    }

    public function eliminarElemento(int $id): void
    {
        LandingElemento::query()->findOrFail($id)->delete();
    }

    public function moverElemento(int $id, string $direccion): void
    {
        $elemento = LandingElemento::query()->findOrFail($id);

        $vecino = LandingElemento::query()
            ->where('coleccion', $elemento->coleccion)
            ->where('orden', $direccion === 'arriba' ? '<' : '>', $elemento->orden)
            ->orderBy('orden', $direccion === 'arriba' ? 'desc' : 'asc')
            ->first();

        if (! $vecino) {
            return;
        }

        [$ordenElemento, $ordenVecino] = [$elemento->orden, $vecino->orden];
        $elemento->update(['orden' => $ordenVecino]);
        $vecino->update(['orden' => $ordenElemento]);
    }
}
