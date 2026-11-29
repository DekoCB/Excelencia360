<?php

declare(strict_types=1);

namespace App\Modules\Landing\Services;

use App\Modules\Landing\Models\LandingContenido;
use App\Modules\Landing\Models\LandingElemento;
use Illuminate\Database\Eloquent\Collection;

/**
 * Lectura del contenido de la landing pública (textos/imágenes
 * únicos en LandingContenido, listas repetibles en LandingElemento).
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
}
