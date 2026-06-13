<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ─────────────────────────────────────────
        // 1. Utilisateur admin
        // ─────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'role'     => 3,
            ]
        );

        // ─────────────────────────────────────────
        // 2. Catégories réalistes
        // ─────────────────────────────────────────
        $categories = [
            ['name' => 'Électronique'],
            ['name' => 'Informatique'],
            ['name' => 'Mobilier de bureau'],
            ['name' => 'Fournitures de bureau'],
            ['name' => 'Outillage'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $categoryIds[] = Category::updateOrCreate(['name' => $cat['name']])->id;
        }

        // ─────────────────────────────────────────
        // 3. Produits réalistes par catégorie
        // ─────────────────────────────────────────

        // Catalogue manuel : chaque produit est associé à sa vraie catégorie
        // index : 0=Électronique, 1=Informatique, 2=Mobilier, 3=Fournitures, 4=Outillage
        $productCatalog = [
            // Électronique (index 0)
            ['name' => 'Écran LED 27 pouces 4K',          'catIndex' => 0, 'price' => 349.99],
            ['name' => 'Imprimante laser couleur',         'catIndex' => 0, 'price' => 289.00],
            ['name' => 'Smartphone professionnel 128 Go',  'catIndex' => 0, 'price' => 499.00],
            ['name' => 'Tablette tactile 10 pouces',       'catIndex' => 0, 'price' => 219.50],

            // Informatique (index 1)
            ['name' => 'Ordinateur portable Core i7',     'catIndex' => 1, 'price' => 899.00],
            ['name' => 'Station de travail fixe',          'catIndex' => 1, 'price' => 1199.00],
            ['name' => 'Clavier mécanique sans fil',       'catIndex' => 1, 'price' => 89.90],
            ['name' => 'Souris ergonomique Bluetooth',     'catIndex' => 1, 'price' => 49.90],
            ['name' => 'Disque SSD externe 1 To',          'catIndex' => 1, 'price' => 109.00],

            // Mobilier de bureau (index 2)
            ['name' => 'Bureau réglable en hauteur',       'catIndex' => 2, 'price' => 459.00],
            ['name' => 'Chaise ergonomique de bureau',     'catIndex' => 2, 'price' => 299.00],
            ['name' => 'Armoire de rangement métallique',  'catIndex' => 2, 'price' => 189.00],

            // Fournitures de bureau (index 3)
            ['name' => 'Ramette papier A4 500 feuilles',   'catIndex' => 3, 'price' => 12.50],
            ['name' => 'Stylos à bille (boîte de 50)',     'catIndex' => 3, 'price' => 15.90],
            ['name' => 'Classeurs rigides A4 (lot de 10)', 'catIndex' => 3, 'price' => 22.00],
            ['name' => 'Ruban adhésif transparent (x10)',  'catIndex' => 3, 'price' => 9.90],
            ['name' => 'Post-it repositionnables 76x76 mm','catIndex' => 3, 'price' => 11.50],

            // Outillage (index 4)
            ['name' => 'Perceuse visseuse sans fil 18V',   'catIndex' => 4, 'price' => 139.00],
            ['name' => 'Niveau laser automatique',         'catIndex' => 4, 'price' => 79.90],
            ['name' => 'Caisse à outils complète 108 pcs', 'catIndex' => 4, 'price' => 64.90],
        ];

        $skuCounters = [0 => 1, 1 => 1, 2 => 1, 3 => 1, 4 => 1];
        $skuPrefixes = ['ELC', 'INF', 'MOB', 'FOU', 'OUT'];

        foreach ($productCatalog as $item) {
            $ci     = $item['catIndex'];
            $prefix = $skuPrefixes[$ci];
            $sku    = $prefix . '-' . str_pad($skuCounters[$ci]++, 3, '0', STR_PAD_LEFT);

            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'name'        => $item['name'],
                    'description' => "Produit de qualité professionnelle. Référence interne : {$sku}.",
                    'price'       => $item['price'],
                    'quantity'    => rand(0, 100),
                    'seuil_alert' => rand(0, 5),
                    'category_id' => $categoryIds[$ci],
                ]
            );
        }

        // ─────────────────────────────────────────
        // 4. Clients avec Faker
        // ─────────────────────────────────────────
        $faker = \Faker\Factory::create('fr_FR');

        for ($i = 0; $i < 10; $i++) {
            Client::updateOrCreate(
                ['email' => $faker->unique()->safeEmail()],
                [
                    'first_name' => $faker->firstName(),
                    'last_name'  => $faker->lastName(),
                    'phone'      => $faker->phoneNumber(),
                    'address'    => $faker->address(),
                ]
            );
        }
    }
}
