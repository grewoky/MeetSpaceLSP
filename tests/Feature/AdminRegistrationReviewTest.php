<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('does not reprocess a registration after it has already been reviewed', function () {
    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $this->actingAs($admin)
        ->patch(route('admin.registrations.reject', $employee))
        ->assertRedirect(route('admin.registrations'))
        ->assertSessionHas('error', 'Pendaftaran ini sudah diproses sebelumnya.');

    expect($employee->fresh()->registration_status)->toBe('approved');
});
