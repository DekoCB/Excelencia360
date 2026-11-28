<?php

declare(strict_types=1);

namespace App\Modules\Landing\Models;

use App\Modules\Landing\Database\Factories\LandingContenidoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Un campo de texto o imagen único y editable de la landing pública
 * (ej. el título del Hero), identificado por su `clave`. Las listas
 * repetibles (cursos, servicios, valores...) viven en LandingElemento.
 *
 * @property int $id
 * @property string $clave
 * @property string|null $valor
 */
class LandingContenido extends Model implements HasMedia
{
    /** @use HasFactory<LandingContenidoFactory> */
    use HasFactory, InteractsWithMedia;

    protected $table = 'landing_contenidos';

    protected $fillable = [
        'clave',
        'valor',
    ];

    protected static function newFactory(): LandingContenidoFactory
    {
        return LandingContenidoFactory::new();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('imagen')->singleFile();
    }
}
