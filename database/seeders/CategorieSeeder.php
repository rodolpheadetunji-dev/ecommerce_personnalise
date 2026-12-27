<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        if (Categorie::exists()) {
            return;
        }

        Categorie::factory()->count(5)->create();
    }
}
