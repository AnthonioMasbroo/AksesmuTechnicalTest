<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Beras Premium Pandan Wangi 5kg',
                'description' => 'Beras pulen berkualitas tinggi kemasan karung 5 kilogram.',
                'price' => 74500.00,
                'stock' => 45,
            ],
            [
                'name' => 'Minyak Goreng Sawit 2L',
                'description' => 'Minyak goreng jernih dua kali penyaringan kemasan pouch 2 liter.',
                'price' => 36500.00,
                'stock' => 80,
            ],
            [
                'name' => 'Gula Pasir Kristal Putih 1kg',
                'description' => 'Gula tebu murni higienis kemasan 1 kilogram.',
                'price' => 17500.00,
                'stock' => 120,
            ],
            [
                'name' => 'Kopi Bubuk Robusta Lampung 250g',
                'description' => 'Kopi sangrai giling halus dengan aroma khas Nusantara.',
                'price' => 28000.00,
                'stock' => 32,
            ],
            [
                'name' => 'Teh Celup Melati Isi 25 Kantong',
                'description' => 'Teh hitam pilihan dengan aroma melati alami.',
                'price' => 9500.00,
                'stock' => 64,
            ],
            [
                'name' => 'Mie Instan Goreng Original (1 Dus)',
                'description' => 'Kemasan karton isi 40 bungkus untuk kebutuhan stok toko.',
                'price' => 118000.00,
                'stock' => 18,
            ],
            [
                'name' => 'Susu UHT Full Cream 1 Liter',
                'description' => 'Susu sapi segar siap minum tanpa tambahan pengawet.',
                'price' => 21000.00,
                'stock' => 0,
            ],
            [
                'name' => 'Sabun Mandi Cair Antibakteri 450ml',
                'description' => null,
                'price' => 26900.00,
                'stock' => 27,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(
                ['name' => $product['name']],
                $product,
            );
        }
    }
}
