<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1',
            'email_verified_at' => now(),
        ]);

        // Create additional admin users
        Admin::create([
            'name' => 'Admin Staff',
            'email' => 'staff@admin.com',
            'password' => Hash::make('staff123'),
            'phone' => '081234567891',
            'address' => 'Jl. Staff No. 2',
            'email_verified_at' => now(),
        ]);
    }
}
