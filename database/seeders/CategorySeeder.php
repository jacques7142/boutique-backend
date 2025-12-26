<?php

// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Électronique',
                'description' => 'Téléphones, ordinateurs, accessoires électroniques'
            ],
            [
                'name' => 'Vêtements',
                'description' => 'Habits pour hommes, femmes et enfants'
            ],
            [
                'name' => 'Alimentation',
                'description' => 'Produits alimentaires et boissons'
            ],
            [
                'name' => 'Cosmétiques',
                'description' => 'Produits de beauté et soins personnels'
            ],
            [
                'name' => 'Articles Ménagers',
                'description' => 'Ustensiles de cuisine et produits ménagers'
            ],
            [
                'name' => 'Papeterie',
                'description' => 'Fournitures scolaires et de bureau'
            ],
            [
                'name' => 'Jouets',
                'description' => 'Jouets pour enfants'
            ],
            [
                'name' => 'Sports',
                'description' => 'Articles de sport et fitness'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
