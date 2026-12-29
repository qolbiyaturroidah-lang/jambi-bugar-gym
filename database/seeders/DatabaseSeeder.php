<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Jambi Bugar',
                'email'    => 'admin@jambibugargym.local',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'manajer'],
            [
                'name'     => 'Manajer Jambi Bugar',
                'email'    => 'manajer@jambibugargym.local',
                'password' => Hash::make('manajer123'),
                'role'     => 'manajer',
            ]
        );

        if (Schema::hasTable('products')) {
            Product::firstOrCreate(
                ['nama' => 'Air Mineral'],
                [
                    'jenis'     => 'minuman',
                    'harga'     => 5000,
                    'is_active' => true,
                ]
            );
        }
    }
}
