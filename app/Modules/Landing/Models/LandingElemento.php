<?php

declare(strict_types=1);

namespace App\Modules\Landing\Models;

use App\Modules\Landing\Database\Factories\LandingElementoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Una fila de una lista repetible de la landing pública (cursos,
 * servicios, valores, propuesta de valor, blog, pilares de
 * "Conócenos"). `datos` guarda los campos propios de cada colección
 * (ej. precio/duracion/docente para un curso).
 *
 * @property int $id
 * @property string $coleccion
 * @property int $orden
 * @property string|null $titulo
 * @property string|null $subtitulo
 * @property string|null $cuerpo
 * @property array<string, mixed>|null $datos
 */
class LandingElemento extends Model implements HasMedia
{
    /** @use HasFactory<LandingElementoFactory> */
    use HasFactory, InteractsWithMedia;

    protected $table = 'landing_elementos';

    protected $fillable = [
        'coleccion',
        'orden',
        'titulo',
        'subtitulo',
        'cuerpo',
        'datos',
    ];

    protected function casts(): array
    {
        return [
            'datos' => 'array',
        ];
    }

    protected static function newFactory(): LandingElementoFactory
    {
        return LandingElementoFactory::new();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('imagen')->singleFile();
    }
}
