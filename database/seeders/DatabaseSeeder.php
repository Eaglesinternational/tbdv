<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin account
        User::firstOrCreate(
            ['email' => 'admin@tonybede.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'admin',
                'status'   => 'active',
                'phone'    => '08000000000',
            ]
        );

        $this->call(SubjectSeeder::class);
    }
}































