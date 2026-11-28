<?php

declare(strict_types=1);

namespace App\Modules\Landing\Database\Factories;

use App\Modules\Landing\Models\LandingContenido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandingContenido>
 */
class LandingContenidoFactory extends Factory
{
    protected $model = LandingContenido::class;

    public function definition(): array
    {
        return [
            'clave' => $this->faker->unique()->slug(3),
            'valor' => $this->faker->sentence(8),
        ];
    }
}
