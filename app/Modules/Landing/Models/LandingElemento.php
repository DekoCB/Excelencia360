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

    /**
     * Adapta este elemento al arreglo que espera cada tarjeta de la
     * landing (course-card/service-card/value-card/feature-card/
     * blog-card ya existentes, construidas antes de este modelo) --
     * así esas tarjetas no cambian, solo lo que las alimenta.
     *
     * @return array<string, mixed>
     */
    public function paraTarjeta(): array
    {
        $datos = $this->datos ?? [];
        $imagen = $this->getFirstMediaUrl('imagen') ?: null;

        return match ($this->coleccion) {
            'cursos' => [
                'id' => $this->id,
                'slug' => $datos['slug'] ?? null,
                'nombre' => $this->titulo,
                'subtitulo' => $this->subtitulo,
                'categoria' => $datos['categoria'] ?? null,
                'icono' => $datos['icono'] ?? null,
                'descripcion' => $this->cuerpo,
                'modalidad' => $datos['modalidad'] ?? null,
                'duracion' => $datos['duracion'] ?? null,
                'precio' => $datos['precio'] ?? null,
                'certificacion' => $datos['certificacion'] ?? null,
                'docente' => $datos['docente'] ?? null,
                'horario' => $datos['horario'] ?? null,
                'imagen' => $imagen,
            ],
            'blog' => [
                'id' => $this->id,
                'titulo' => $this->titulo,
                'extracto' => $this->cuerpo,
                'categoria' => $datos['categoria'] ?? null,
                'fecha' => $datos['fecha'] ?? null,
                'autor' => $datos['autor'] ?? null,
                'url' => $datos['url'] ?? null,
                'imagen' => $imagen,
            ],
            default => [
                'id' => $this->id,
                'nombre' => $this->titulo,
                'titulo' => $this->titulo,
                'descripcion' => $this->cuerpo,
                'icono' => $datos['icono'] ?? null,
            ],
        };
    }
}
