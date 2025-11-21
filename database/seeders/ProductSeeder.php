<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = Seller::first();

        if (! $seller) {
            $this->command?->warn('Tidak ada seller, produk tidak dibuat.');
            return;
        }

        Product::updateOrCreate(
            ['name' => 'Produk Contoh'],
            [
                'description' => 'Contoh produk untuk uji akses.',
                'price' => 100000,
                'stock' => 10,
                'seller_id' => $seller->id,
            ]
        );
    }
}
