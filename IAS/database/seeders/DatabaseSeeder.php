<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create one login account for each role
        foreach ([
            ['Carla Mendoza', 'super@example.com', 'super_admin'],
            ['Ben Santos', 'admin@example.com', 'admin'],
            ['Ana Reyes', 'staff@example.com', 'staff'],
        ] as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'role' => $role,
                    'password' => 'password',
                ]
            );
        }

        // Create inventory categories
        $categories = [];

        foreach (['Other', 'Laptop', 'Keyboard', 'Monitor', 'Printer'] as $name) {
            $categories[$name] = Category::firstOrCreate([
                'name' => $name,
            ]);
        }

        // Create sample hardware inventory
        foreach ([
            ['Dell Latitude 5440', 'Laptop', 'SN-1001', 'IT Room'],
            ['Logitech MX Keys', 'Keyboard', 'SN-1002', 'IT Room'],
            ['LG 27" Monitor', 'Monitor', 'SN-1003', 'Storage A'],
            ['HP LaserJet Pro', 'Printer', 'SN-1004', '2nd Floor'],
        ] as [$name, $category, $serial, $location]) {
            Item::updateOrCreate(
                ['serial_number' => $serial],
                [
                    'name' => $name,
                    'category_id' => $categories[$category]->id,
                    'location' => $location,
                    'quantity' => 1,
                    'status' => 'in_stock',
                ]
            );
        }
    }
}
