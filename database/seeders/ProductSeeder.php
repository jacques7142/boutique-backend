<?php

// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Électronique
            [
                'name' => 'Samsung Galaxy A14',
                'description' => 'Smartphone Android 4GB RAM, 64GB Storage',
                'price' => 95000,
                'quantity' => 15,
                'barcode' => '8806094559347',
                'category_id' => 1,
                'min_stock_alert' => 5,
            ],
            [
                'name' => 'iPhone 13',
                'description' => 'Apple iPhone 13 128GB',
                'price' => 450000,
                'quantity' => 8,
                'barcode' => '0194252707456',
                'category_id' => 1,
                'min_stock_alert' => 3,
            ],
            [
                'name' => 'Écouteurs Bluetooth',
                'description' => 'Écouteurs sans fil TWS',
                'price' => 15000,
                'quantity' => 50,
                'barcode' => '6925281977329',
                'category_id' => 1,
                'min_stock_alert' => 10,
            ],
            [
                'name' => 'Chargeur Rapide USB-C',
                'description' => 'Chargeur 20W Quick Charge',
                'price' => 5000,
                'quantity' => 100,
                'barcode' => '6925281978036',
                'category_id' => 1,
                'min_stock_alert' => 20,
            ],

            // Vêtements
            [
                'name' => 'T-Shirt Homme',
                'description' => 'T-shirt coton, taille M',
                'price' => 3500,
                'quantity' => 80,
                'barcode' => '5901234123457',
                'category_id' => 2,
                'min_stock_alert' => 15,
            ],
            [
                'name' => 'Robe Femme',
                'description' => 'Robe élégante, taille L',
                'price' => 12000,
                'quantity' => 25,
                'barcode' => '5901234123464',
                'category_id' => 2,
                'min_stock_alert' => 5,
            ],
            [
                'name' => 'Jean Homme',
                'description' => 'Jean slim fit, taille 32',
                'price' => 8500,
                'quantity' => 40,
                'barcode' => '5901234123471',
                'category_id' => 2,
                'min_stock_alert' => 10,
            ],

            // Alimentation
            [
                'name' => 'Riz 25kg',
                'description' => 'Riz parfumé qualité supérieure',
                'price' => 18000,
                'quantity' => 30,
                'barcode' => '6920238010019',
                'category_id' => 3,
                'min_stock_alert' => 10,
            ],
            [
                'name' => 'Huile Végétale 5L',
                'description' => 'Huile de cuisine raffinée',
                'price' => 8500,
                'quantity' => 45,
                'barcode' => '6920238010026',
                'category_id' => 3,
                'min_stock_alert' => 15,
            ],
            [
                'name' => 'Sucre 1kg',
                'description' => 'Sucre cristallisé blanc',
                'price' => 1200,
                'quantity' => 200,
                'barcode' => '6920238010033',
                'category_id' => 3,
                'min_stock_alert' => 50,
            ],

            // Cosmétiques
            [
                'name' => 'Savon de Marseille',
                'description' => 'Savon naturel 200g',
                'price' => 1500,
                'quantity' => 150,
                'barcode' => '3401360011847',
                'category_id' => 4,
                'min_stock_alert' => 30,
            ],
            [
                'name' => 'Shampoing Dove',
                'description' => 'Shampoing hydratant 400ml',
                'price' => 3500,
                'quantity' => 60,
                'barcode' => '8710908327681',
                'category_id' => 4,
                'min_stock_alert' => 15,
            ],
            [
                'name' => 'Crème Visage',
                'description' => 'Crème hydratante anti-âge',
                'price' => 8000,
                'quantity' => 35,
                'barcode' => '3600523368389',
                'category_id' => 4,
                'min_stock_alert' => 10,
            ],

            // Articles Ménagers
            [
                'name' => 'Assiettes (Set de 6)',
                'description' => 'Assiettes en céramique blanches',
                'price' => 6500,
                'quantity' => 20,
                'barcode' => '4006166345784',
                'category_id' => 5,
                'min_stock_alert' => 5,
            ],
            [
                'name' => 'Casserole 3L',
                'description' => 'Casserole antiadhésive avec couvercle',
                'price' => 12000,
                'quantity' => 18,
                'barcode' => '4006166345791',
                'category_id' => 5,
                'min_stock_alert' => 5,
            ],

            // Papeterie
            [
                'name' => 'Cahier 100 pages',
                'description' => 'Cahier à grands carreaux',
                'price' => 500,
                'quantity' => 300,
                'barcode' => '3210123456789',
                'category_id' => 6,
                'min_stock_alert' => 50,
            ],
            [
                'name' => 'Stylo BIC (Boîte de 10)',
                'description' => 'Stylos à bille bleus',
                'price' => 2000,
                'quantity' => 100,
                'barcode' => '3086123456789',
                'category_id' => 6,
                'min_stock_alert' => 20,
            ],

            // Jouets
            [
                'name' => 'Poupée Barbie',
                'description' => 'Poupée avec accessoires',
                'price' => 15000,
                'quantity' => 12,
                'barcode' => '0887961707090',
                'category_id' => 7,
                'min_stock_alert' => 3,
            ],
            [
                'name' => 'Ballon de Football',
                'description' => 'Ballon taille 5',
                'price' => 8000,
                'quantity' => 25,
                'barcode' => '4059811138',
                'category_id' => 8,
                'min_stock_alert' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
