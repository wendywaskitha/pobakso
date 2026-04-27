<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin
        User::firstOrCreate(
            ['email' => 'admin@posbakso.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        // Create demo kasir
        User::firstOrCreate(
            ['email' => 'kasir@posbakso.com'],
            [
                'name' => 'Kasir Demo',
                'password' => Hash::make('kasir123'),
                'role' => User::ROLE_KASIR,
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Admin user created successfully!');
        $this->command->info('📧 Email: admin@posbakso.com');
        $this->command->info('🔑 Password: admin123');
        $this->command->newLine();
        $this->command->info('✅ Kasir user created successfully!');
        $this->command->info('📧 Email: kasir@posbakso.com');
        $this->command->info('🔑 Password: kasir123');
    }
}
