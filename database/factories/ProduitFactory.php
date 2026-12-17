<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        $nom = fake()->randomElement([
            'Montre personnalisable',
            'Bracelet gravé',
            'Chaussures personnalisées',
            'Cardigan sur mesure',
            'Bracelet en acier',
            'Montre élégante',
        ]);

        return [
            'categorie_id' => null,
            'nom' => $nom,
            'slug' => Str::slug($nom) . '-' . fake()->unique()->numberBetween(1, 99999),
            'description' => fake()->paragraph(),
            'prix' => fake()->randomFloat(2, 5000, 150000),
            'quantite_stock' => fake()->numberBetween(0, 100),
            'chemin_image' => null,
            'champs_personnalisation' => [
                [
                    'nom' => 'texte_gravure',
                    'type' => 'text',
                    'obligatoire' => false,
                ],
                [
                    'nom' => 'couleur',
                    'type' => 'select',
                    'options' => ['Noir', 'Or', 'Argent'],
                    'obligatoire' => false,
                ],
            ],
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
