<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('meetspace.admin.email');
        $password = config('meetspace.admin.password');

        if (
            ! is_string($email)
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password)
            || strlen($password) < 12
        ) {
            throw new RuntimeException(
                'Atur ADMIN_EMAIL yang valid dan ADMIN_PASSWORD minimal 12 karakter sebelum menjalankan seeder.'
            );
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
            ]
        );

        $admin->forceFill([
            'role' => 'admin',
            'registration_status' => 'approved',
        ])->save();
    }
}
