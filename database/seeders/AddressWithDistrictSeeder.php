<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Address;

class AddressWithDistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user
        $user = User::first();
        
        if (!$user) {
            $this->command->error('No user found. Please run UserSeeder first.');
            return;
        }

        // Create address with district data for Jakarta Pusat
        Address::create([
            'user_id' => $user->id,
            'name' => 'Test User',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 123',
            'province_id' => 10, // DKI Jakarta
            'province_name' => 'DKI JAKARTA',
            'city_id' => 137, // Jakarta Pusat
            'city_name' => 'JAKARTA PUSAT',
            'city' => 'JAKARTA PUSAT', // For backward compatibility
            'district_id' => 1341, // Gambir
            'district_name' => 'GAMBIR',
            'subdistrict_id' => 19340, // Budiman
            'subdistrict_name' => 'BUDIMAN',
            'postal_code' => '10110',
            'is_primary' => true,
        ]);

        // Create another address for Bandung
        Address::create([
            'user_id' => $user->id,
            'name' => 'Test User 2',
            'phone' => '081234567891',
            'address' => 'Jl. Asia Afrika No. 456',
            'province_id' => 5, // Jawa Barat
            'province_name' => 'JAWA BARAT',
            'city_id' => 23, // Bandung
            'city_name' => 'BANDUNG',
            'city' => 'BANDUNG', // For backward compatibility
            'district_id' => 152, // Bandung Wetan
            'district_name' => 'BANDUNG WETAN',
            'subdistrict_id' => 19350, // Example subdistrict
            'subdistrict_name' => 'CITARUM',
            'postal_code' => '40115',
            'is_primary' => false,
        ]);

        $this->command->info('Addresses with district data created successfully!');
    }
}
