<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

it('shows the password recovery and password reset forms', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSeeText('Lupa Password?');

    $this->get(route('password.reset', [
        'token' => 'example-token',
        'email' => 'employee@example.test',
    ]))
        ->assertOk()
        ->assertSeeText('Buat Kata Sandi Baru')
        ->assertSee('employee@example.test');
});

it('sends a generic reset response and notifies only registered email addresses', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'employee@example.test']);
    $genericStatus = 'Jika alamat email tersebut terdaftar, tautan reset kata sandi akan dikirim.';

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', $genericStatus);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification, array $channels): bool {
        return in_array('mail', $channels, true) && $notification->token !== '';
    });

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => 'unknown@example.test'])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', $genericStatus);

    Notification::assertSentTimes(ResetPassword::class, 1);
});

it('resets the password with a valid token and consumes that token', function () {
    $user = User::factory()->create();
    $user->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();
    $token = Password::createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('success');

    $this->assertGuest();
    expect(Hash::check('new-secure-password', $user->refresh()->password))->toBeTrue();

    $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'another-secure-password',
            'password_confirmation' => 'another-secure-password',
        ])
        ->assertRedirect(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertSessionHasErrors('email');

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'new-secure-password',
    ])->assertRedirect(route('employee.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects expired and invalid reset tokens', function () {
    $user = User::factory()->create();
    $expiredToken = Password::createToken($user);

    $this->travel(61)->minutes();

    $this->post(route('password.update'), [
        'token' => $expiredToken,
        'email' => $user->email,
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])->assertSessionHasErrors('email');

    $this->travelBack();

    $this->post(route('password.update'), [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

it('requires matching password confirmation', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-secure-password',
        'password_confirmation' => 'different-password',
    ])->assertSessionHasErrors('password');

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

it('does not change account role or approval status during a reset', function () {
    $user = User::factory()->create();
    $user->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'pending',
    ])->save();
    $token = Password::createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])->assertRedirect(route('login'));

    expect($user->refresh()->role)->toBe('karyawan')
        ->and($user->registration_status)->toBe('pending');

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'new-secure-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rate limits repeated password reset requests', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('password.email'), [
            'email' => 'unknown@example.test',
        ]);
    }

    $this->post(route('password.email'), [
        'email' => 'unknown@example.test',
    ])->assertTooManyRequests();
});
