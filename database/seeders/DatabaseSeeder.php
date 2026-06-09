<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@vps.test'],
            [
                'name' => 'Admin VPS',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@vps.test'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        Package::updateOrCreate(
            ['name' => 'VPS Starter'],
            [
                'cpu' => '1 vCPU',
                'ram' => '1 GB',
                'storage' => '20 GB SSD',
                'bandwidth' => '1 TB',
                'price' => 99000,
                'description' => 'Cocok untuk website kecil dan testing.',
                'is_active' => true,
            ]
        );

        Package::updateOrCreate(
            ['name' => 'VPS Pro'],
            [
                'cpu' => '2 vCPU',
                'ram' => '4 GB',
                'storage' => '60 GB SSD',
                'bandwidth' => '2 TB',
                'price' => 249000,
                'description' => 'Untuk project menengah dan aplikasi production.',
                'is_active' => true,
            ]
        );

        Package::updateOrCreate(
            ['name' => 'VPS Business'],
            [
                'cpu' => '4 vCPU',
                'ram' => '8 GB',
                'storage' => '120 GB SSD',
                'bandwidth' => '4 TB',
                'price' => 499000,
                'description' => 'Ideal untuk aplikasi dengan trafik lebih tinggi.',
                'is_active' => true,
            ]
        );
    }
}
