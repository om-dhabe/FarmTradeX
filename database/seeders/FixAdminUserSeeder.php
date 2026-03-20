<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FixAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = AdminUser::where('email', 'admin@farmtradex.com')->first();

        if ($admin) {
            $admin->password = Hash::make('superadmin');
            $admin->save();
            $this->command->info('Admin user password updated successfully.');
        } else {
            // Create the user if it doesn't exist
            AdminUser::create([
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
            ]);
            $this->command->info('Admin user created successfully.');
        }
    }
}
