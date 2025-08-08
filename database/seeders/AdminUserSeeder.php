<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        $adminExists = User::where('email', 'admin@admin.com')->exists();
        $superAdminExists = User::where('email', 'admin@administrator')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@admin.com',
                'password' => Hash::make('1234admin'),
                'role' => 'admin', // Assuming you have a role field
                'email_verified_at' => now(),
            ]);

            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@admin.com');
            $this->command->info('Password: 1234admin');
        } else {
            $this->command->info('Admin user already exists!');
        }

        // Tambahkan super admin
        if (!$superAdminExists) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@administrator',
                'password' => Hash::make('admin#12'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);
            $this->command->info('Super Admin user created successfully!');
            $this->command->info('Email: admin@administrator');
            $this->command->info('Password: admin#12');
        } else {
            $this->command->info('Super Admin user already exists!');
        }
    }
}
