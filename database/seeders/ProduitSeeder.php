<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        if (Produit::exists()) {
            return;
        }

        $categories = Categorie::where('est_actif', true)->pluck('id');

        if ($categories->isEmpty()) {
            return;
        }

        Produit::factory()
            ->count(20)
            ->state(fn () => [
                'categorie_id' => $categories->random(),
            ])
            ->create();
    }
}
