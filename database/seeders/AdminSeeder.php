<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@meetspace.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345'),
            ]
        );

        $admin->forceFill([
            'role' => 'admin',
            'registration_status' => 'approved',
        ])->save();
    }
}
