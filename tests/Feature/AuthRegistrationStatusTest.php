<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows a registration status only after verifying the account password', function () {
    $user = User::factory()->create(['email' => 'employee@example.test']);
    $user->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'pending',
    ])->save();

    $this->get(route('registration-status.show'))
        ->assertOk()
        ->assertSeeText('Periksa Status Pendaftaran');

    $this->post(route('registration-status.check'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertSeeText('Menunggu Persetujuan');

    $user->forceFill(['registration_status' => 'rejected'])->save();

    $this->post(route('registration-status.check'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertSeeText('Ditolak');

    $user->forceFill(['registration_status' => 'approved'])->save();

    $this->post(route('registration-status.check'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertSeeText('Disetujui');
});

it('does not disclose registration status when the credentials are incorrect', function () {
    $user = User::factory()->create(['email' => 'employee@example.test']);
    $user->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'pending',
    ])->save();

    $this->from(route('registration-status.show'))
        ->post(route('registration-status.check'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])
        ->assertRedirect(route('registration-status.show'))
        ->assertSessionHasErrors('email');
});

it('limits repeated login attempts', function () {
    for ($attempt = 0; $attempt < 6; $attempt++) {
        $this->post(route('login.store'), [
            'email' => 'employee@example.test',
            'password' => 'incorrect-password',
        ]);
    }

    $this->post(route('login.store'), [
        'email' => 'employee@example.test',
        'password' => 'incorrect-password',
    ])->assertTooManyRequests();
});
