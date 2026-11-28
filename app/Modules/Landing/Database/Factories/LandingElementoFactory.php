<?php

declare(strict_types=1);

namespace App\Modules\Landing\Database\Factories;

use App\Modules\Landing\Models\LandingElemento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandingElemento>
 */
class LandingElementoFactory extends Factory
{
    protected $model = LandingElemento::class;

    public function definition(): array
    {
        return [
            'coleccion' => 'servicios',
            'orden' => 0,
            'titulo' => $this->faker->words(3, true),
            'subtitulo' => null,
            'cuerpo' => $this->faker->sentence(10),
            'datos' => ['icono' => 'briefcase'],
        ];
    }
}
