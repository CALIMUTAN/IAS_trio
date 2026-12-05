<?php

namespace Database\Seeders;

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
        // One login per role
        foreach ([
            ['Carla Mendoza', 'super@example.com', 'super_admin'],
            ['Ben Santos',    'admin@example.com', 'admin'],
            ['Ana Reyes',     'staff@example.com', 'staff'],
        ] as [$name, $email, $role]) {
            User::create([
                'name'     => $name,
                'email'    => $email,
                'role'     => $role,
                'password' => 'password', // hashed automatically by the 'hashed' cast
            ]);
        }

        // Sample hardware so the inventory page isn't empty
        foreach ([
            ['Dell Latitude 5440',  'Laptop',   'SN-1001', 'IT Room'],
            ['Logitech MX Keys',    'Keyboard', 'SN-1002', 'IT Room'],
            ['LG 27" Monitor',      'Monitor',  'SN-1003', 'Storage A'],
            ['HP LaserJet Pro',     'Printer',  'SN-1004', '2nd Floor'],
        ] as [$name, $category, $serial, $location]) {
            Item::create([
                'name'          => $name,
                'category'      => $category,
                'serial_number' => $serial,
                'location'      => $location,
            ]);
        }
    }
}