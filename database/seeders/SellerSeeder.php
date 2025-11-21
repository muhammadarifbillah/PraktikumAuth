<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        Seller::updateOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Toko Satu',
                'shop_name' => 'Toko Satu Official',
                'password' => Hash::make('password'),
            ]
        );
    }
}
