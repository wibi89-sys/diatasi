<?php

namespace Database\Seeders;

use App\Models\Guard;
use Illuminate\Database\Seeder;

class GuardSeeder extends Seeder
{
    public function run(): void
    {
        $guards = [
            [
                'name' => 'Budi Santoso',
                'phone' => '08123456789',
                'status' => 'online',
                'current_lat' => -6.1754,
                'current_lng' => 106.8272,
                'accuracy' => 5.2,
            ],
            [
                'name' => 'Siti Aminah',
                'phone' => '08987654321',
                'status' => 'online',
                'current_lat' => -6.1800,
                'current_lng' => 106.8300,
                'accuracy' => 3.8,
            ],
            [
                'name' => 'Agus Wijaya',
                'phone' => '08555444333',
                'status' => 'offline',
                'current_lat' => -6.1700,
                'current_lng' => 106.8200,
                'accuracy' => 10.5,
            ],
            [
                'name' => 'Rina Kartika',
                'phone' => '081122334455',
                'status' => 'online',
                'current_lat' => -6.1900,
                'current_lng' => 106.8400,
                'accuracy' => 4.1,
            ],
        ];

        foreach ($guards as $guard) {
            Guard::create($guard);
        }
    }
}
