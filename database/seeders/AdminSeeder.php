<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'id' => 'admin-1',
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'super_admin' => 'yes',
            ]
        );
    }
}