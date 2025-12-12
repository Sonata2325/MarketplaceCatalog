<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@marketplace.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin', 'is_verified' => true, 'email_verified_at' => now()]
        );

        // 10 sellers (3 active, 7 pending/waiting - handled in SellerSeeder)
        foreach (range(1, 10) as $i) {
            User::firstOrCreate(
                ['email' => "seller{$i}@marketplace.com"],
                ['name' => "Seller {$i}", 'password' => Hash::make('password'), 'role' => 'seller', 'is_verified' => true, 'email_verified_at' => now()]
            );
        }

        // 10 visitors
        foreach (range(1, 10) as $i) {
            User::firstOrCreate(
                ['email' => "visitor{$i}@marketplace.com"],
                ['name' => "Visitor {$i}", 'password' => Hash::make('password'), 'role' => 'visitor', 'is_verified' => false, 'email_verified_at' => null]
            );
        }
    }
}