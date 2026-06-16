<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HostingPackage;
use App\Models\PaymentMethod;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@hms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@hms.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Packages
        HostingPackage::create([
            'name' => 'Starter Plan',
            'price' => 50000,
            'storage' => '1 GB',
            'bandwidth' => 'Unlimited',
            'duration' => 30,
            'description' => 'Perfect for small blogs and personal websites.',
        ]);

        HostingPackage::create([
            'name' => 'Business Plan',
            'price' => 150000,
            'storage' => '10 GB',
            'bandwidth' => 'Unlimited',
            'duration' => 30,
            'description' => 'Best for growing businesses and online stores.',
        ]);

        // Payment Methods
        PaymentMethod::create([
            'name' => 'QRIS (Automatic)',
            'type' => 'qris',
            'is_active' => true,
        ]);

        PaymentMethod::create([
            'name' => 'Bank Transfer (Manual)',
            'type' => 'transfer',
            'account_name' => 'HMS Hosting',
            'account_number' => '1234567890',
            'is_active' => true,
        ]);

        // Settings
        Setting::create([
            'site_name' => 'HMS Hosting',
            'whatsapp_number' => '628123456789',
            'whatsapp_message' => 'Halo HMS Hosting, saya butuh bantuan terkait hosting saya.',
            'email' => 'support@hms.com',
            'address' => 'Jl. Digital No. 1, Jakarta, Indonesia',
        ]);
    }
}
