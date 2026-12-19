<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Data contoh barang per kategori. Satu barang sengaja dibuat stok 0
     * supaya validasi "barang sudah habis" bisa langsung didemokan.
     */
    public function run()
    {
        $data = [
            'Makanan' => [
                ['Bakmi Goreng Spesial', 25000, 40],
                ['Nasi Ayam Geprek', 22000, 30],
                ['Roti Bakar Cokelat', 15000, 0], // stok habis
            ],
            'Minuman' => [
                ['Es Teh Manis Jumbo', 8000, 100],
                ['Kopi Susu Gula Aren', 18000, 60],
            ],
            'Elektronik' => [
                ['Mouse Wireless Silent', 95000, 25],
                ['Kabel Data USB-C 1 Meter', 35000, 80],
            ],
            'Pakaian' => [
                ['Kaos Polos Katun Hitam', 65000, 50],
                ['Topi Baseball Navy', 45000, 35],
            ],
            'Alat Tulis' => [
                ['Buku Tulis Kotak 58 Lembar', 7500, 200],
                ['Pulpen Gel Hitam 0.5mm', 5000, 150],
            ],
        ];

        foreach ($data as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($items as [$name, $price, $stock]) {
                Item::firstOrCreate(
                    ['category_id' => $category->id, 'name' => $name],
                    ['price' => $price, 'stock' => $stock]
                );
            }
        }
    }
}
