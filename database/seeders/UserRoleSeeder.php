<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UPT;
use App\Models\Guard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create UPTs
        $uptJakarta = UPT::create(['name' => 'UPT Jakarta Pusat', 'code' => 'UPT-JKP']);
        $uptBandung = UPT::create(['name' => 'UPT Bandung', 'code' => 'UPT-BDG']);

        // 2. Create Users
        User::create([
            'name' => 'Admin Kanwil',
            'email' => 'admin@kanwil.go.id',
            'password' => Hash::make('password'),
            'role' => 'kanwil',
            'upt_id' => null,
        ]);

        User::create([
            'name' => 'Admin UPT Jakarta',
            'email' => 'admin@uptjakarta.go.id',
            'password' => Hash::make('password'),
            'role' => 'upt',
            'upt_id' => $uptJakarta->id,
        ]);

        User::create([
            'name' => 'Petugas Lapangan',
            'email' => 'petugas@diatasi.go.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'upt_id' => $uptJakarta->id,
        ]);

        // 3. Link existing guards to UPTs
        Guard::whereIn('name', ['Budi Santoso', 'Siti Aminah'])->update(['upt_id' => $uptJakarta->id]);
        Guard::whereIn('name', ['Agus Wijaya', 'Rina Kartika'])->update(['upt_id' => $uptBandung->id]);
    }
}
