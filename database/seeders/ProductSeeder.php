<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Caramel Macchiato',
                'category' => 'Minuman',
                'price' => 38000,
                'description' => 'Espresso fresh dengan vanilla syrup, susu steam lembut, dan saus karamel di atasnya.',
                'image' => 'product-images/dummy-caramel.jpeg',
            ],
            [
                'name' => 'Signature Aren Latte',
                'category' => 'Minuman',
                'price' => 28000,
                'description' => 'Kopi susu gula aren kekinian dengan biji kopi arabika pilihan dan gula aren asli.',
                'image' => 'product-images/dummy-aren.jpeg',
            ],
            [
                'name' => 'Classic Cappuccino',
                'category' => 'Minuman',
                'price' => 30000,
                'description' => 'Keseimbangan sempurna antara espresso, susu steam, dan foam tebal.',
                'image' => 'product-images/dummy-cappuccino.jpg',
            ],
            [
                'name' => 'Hazelnut Choco',
                'category' => 'Minuman',
                'price' => 35000,
                'description' => 'Perpaduan cokelat belgia yang rich dengan sensasi kacang hazelnut. Non-coffee.',
                'image' => 'product-images/dummy-choco.jpg',
            ],
            [
                'name' => 'Butter Croissant',
                'category' => 'Snack',
                'price' => 22000,
                'description' => 'Pastry renyah berlapis khas Perancis dengan aroma butter yang kuat.',
                'image' => 'product-images/dummy-croissant.jpg',
            ],
            [
                'name' => 'Beef Quiche',
                'category' => 'Snack',
                'price' => 28000,
                'description' => 'Pie gurih isi daging asap, telur, dan keju. Cocok untuk sarapan ringan.',
                'image' => 'product-images/dummy-quiche.jpg',
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
