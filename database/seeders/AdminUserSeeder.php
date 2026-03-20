<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admin_users')->insert([
            [
                'first_name' => 'Super',
                'middle_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@farmtradex.com',
                'password' => Hash::make('superadmin'),
                'confirmation_password' => Hash::make('superadmin'),
                'email_verified' => true,
                'mobile_no_verified' => true,
                'is_active' => true,
                'reports' => true,
                'approval' => true,
                'trading' => true,
                'users' => true,
                'masters' => true,
                'payments' => true,
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
