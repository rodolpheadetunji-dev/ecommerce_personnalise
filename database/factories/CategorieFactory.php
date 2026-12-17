<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {
        $nom = fake()->unique()->randomElement([
            'Montres',
            'Bracelets',
            'Chaussures',
            'Cardigans',
            'Accessoires',
        ]);

        return [
            'nom' => $nom,
            'slug' => Str::slug($nom),
            'description' => fake()->sentence(12),
            'image_path' => null,
            'est_actif' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_actif' => false,
        ]);
    }
}
