<?php

namespace Database\Seeders;

use App\Models\Buyer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    public function run(): void
    {
        Buyer::updateOrCreate(
            ['email' => 'buyer@example.com'],
            [
                'name' => 'Pembeli Satu',
                'password' => Hash::make('password'),
            ]
        );
    }
}
