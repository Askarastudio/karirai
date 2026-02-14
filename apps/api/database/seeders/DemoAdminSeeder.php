<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo admin user
        User::updateOrCreate(
            ['email' => 'admin@karirai.com'],
            [
                'name' => 'Admin KARIRAI',
                'email' => 'admin@karirai.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'is_premium' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create demo regular user
        User::updateOrCreate(
            ['email' => 'user@karirai.com'],
            [
                'name' => 'Demo User',
                'email' => 'user@karirai.com',
                'password' => Hash::make('user123'),
                'is_admin' => false,
                'is_premium' => false,
                'email_verified_at' => now(),
            ]
        );

        // Create demo premium user
        User::updateOrCreate(
            ['email' => 'premium@karirai.com'],
            [
                'name' => 'Premium User',
                'email' => 'premium@karirai.com',
                'password' => Hash::make('premium123'),
                'is_admin' => false,
                'is_premium' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Demo users created successfully!');
        $this->command->info('');
        $this->command->info('📧 Admin Login:');
        $this->command->info('   Email: admin@karirai.com');
        $this->command->info('   Password: admin123');
        $this->command->info('');
        $this->command->info('📧 Regular User Login:');
        $this->command->info('   Email: user@karirai.com');
        $this->command->info('   Password: user123');
        $this->command->info('');
        $this->command->info('📧 Premium User Login:');
        $this->command->info('   Email: premium@karirai.com');
        $this->command->info('   Password: premium123');
    }
}
