<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gadgetstore.id'],
            [
                'name' => 'Administrator Toko',
                'phone' => '081234567890',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@gadgetstore.id'],
            [
                'name' => 'Budi Santoso',
                'phone' => '082198765432',
                'password' => Hash::make('Customer123!'),
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Rumah Utama'],
            [
                'recipient_name' => 'Budi Santoso',
                'phone' => '082198765432',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'postal_code' => '12160',
                'full_address' => 'Jl. Senopati No. 45, RT 04/RW 02',
                'is_default' => true,
            ]
        );
    }
}