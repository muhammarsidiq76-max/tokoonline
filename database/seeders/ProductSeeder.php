<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Sepatu Sneakers Casual Canvas Pria Wanita FlexRun',
                'description' => 'Sepatu casual trendy dengan bahan canvas breathable. Cocok untuk kuliah, nongkrong, dan aktivitas sehari-hari.',
                'price' => 149000,
                'stock' => 25,
                'image' => 'products/sepatu.jpg',
            ],
            [
                'name' => 'Kemeja Oversize Unisex Rayon Premium Style Korea',
                'description' => 'Bahan Rayon Uniqlo adem dan jatuh. Potongan Korean style oversize nyaman dipakai seharian.',
                'price' => 89000,
                'stock' => 50,
                'image' => 'products/kemeja.jpg',
            ],
            [
                'name' => 'Headset Bluetooth Wireless TWS Pro Bass Latency Rendah',
                'description' => 'TWS Bluetooth 5.3 dengan fitur noise reduction dan deep bass. Suara jernih untuk musik dan gaming.',
                'price' => 119000,
                'stock' => 12,
                'image' => 'products/tws.jpg',
            ],
            [
                'name' => 'Tas Ransel Laptop Backpack Water Resistant 15.6 Inch',
                'description' => 'Tas punggung anti air dilengkapi slot USB charger port dan tempat laptop terlindungi busa tebal.',
                'price' => 175000,
                'stock' => 30,
                'image' => 'products/tas.jpg',
            ],
        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(['name' => $prod['name']], $prod);
        }

        $this->call([
        UserSeeder::class,
        ProductSeeder::class,
    ]);
    
    }
}