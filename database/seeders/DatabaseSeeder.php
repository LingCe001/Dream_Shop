<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Name' => 'Shirt', 'Description' => 'T-shirts, shirts and tops'],
            ['Name' => 'Pants', 'Description' => 'Trousers, jeans and shorts'],
            ['Name' => 'Socks', 'Description' => 'Socks and hosiery'],
            ['Name' => 'Shoes', 'Description' => 'Footwear for all occasions'],
            ['Name' => 'Belt', 'Description' => 'Belts and accessories'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['Name' => $category['Name']],
                ['Description' => $category['Description']]
            );

            $folder = public_path('img/'.$category['Name']);
            if (! is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
        }

        $users = [
            [
                'name' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@dreamshop.test',
                'pass' => 'admin123',
                'level' => 'admin',
                'phone' => '010000001',
            ],
            [
                'name' => 'Manager User',
                'username' => 'manager',
                'email' => 'manager@dreamshop.test',
                'pass' => 'manager123',
                'level' => 'manager',
                'phone' => '010000002',
            ],
            [
                'name' => 'Sales User',
                'username' => 'sales',
                'email' => 'sales@dreamshop.test',
                'pass' => 'sales123',
                'level' => 'sales',
                'phone' => '010000003',
            ],
            [
                'name' => 'Customer User',
                'username' => 'customer',
                'email' => 'customer@dreamshop.test',
                'pass' => 'customer123',
                'level' => 'customer',
                'phone' => '010000004',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
