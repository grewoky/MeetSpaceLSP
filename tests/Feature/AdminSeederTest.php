<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('requires configured admin credentials before seeding', function () {
    config([
        'meetspace.admin.email' => null,
        'meetspace.admin.password' => null,
    ]);

    expect(fn () => (new AdminSeeder)->run())
        ->toThrow(RuntimeException::class);
});

it('creates an admin from configured credentials', function () {
    config([
        'meetspace.admin.email' => 'admin@example.test',
        'meetspace.admin.password' => 'a-strong-password-123',
    ]);

    (new AdminSeeder)->run();

    $this->assertDatabaseHas('users', [
        'email' => 'admin@example.test',
        'role' => 'admin',
        'registration_status' => 'approved',
    ]);

    expect(Hash::check(
        'a-strong-password-123',
        User::where('email', 'admin@example.test')->value('password'),
    ))->toBeTrue();
});
