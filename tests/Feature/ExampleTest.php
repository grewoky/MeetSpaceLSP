<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSeeText('Kelola Ruang Meeting dengan Lebih Mudah.')
        ->assertDontSee('A Better Space for');
});

test('registration validation messages use Indonesian', function () {
    $this->from('/register')
        ->post('/register', [
            'name' => '',
            'email' => 'alamat-tidak-valid',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertRedirect('/register')
        ->assertSessionHasErrors([
            'name' => 'Kolom nama lengkap wajib diisi.',
            'email' => 'Kolom alamat email harus berisi alamat email yang valid.',
            'password' => 'Kolom kata sandi wajib diisi.',
        ]);
});

test('authentication forms display Indonesian labels', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSeeText('Alamat Email')
        ->assertSeeText('Kata Sandi')
        ->assertDontSee('Login');

    $this->get('/register')
        ->assertOk()
        ->assertSeeText('Daftarkan akun karyawan')
        ->assertSeeText('Konfirmasi Kata Sandi')
        ->assertDontSee('Register');
});
