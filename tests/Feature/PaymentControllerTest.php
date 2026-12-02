<?php

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('stores new payment proofs on a private disk', function () {
    Storage::fake('local');
    Storage::fake('public');

    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);

    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'status' => 'approved',
    ]);

    $this->actingAs($employee)
        ->post(route('employee.payments.store', $booking), [
            'payment_proof' => UploadedFile::fake()->image('proof.png'),
            'amount' => 999999,
        ])
        ->assertRedirect(route('employee.bookings.index'))
        ->assertSessionHas('success');

    $payment = Payment::where('booking_id', $booking->id)->firstOrFail();

    expect(Storage::disk('local')->exists($payment->payment_proof))->toBeTrue();
    expect(Storage::disk('public')->exists($payment->payment_proof))->toBeFalse();
    $this->assertDatabaseHas('payments', [
        'booking_id' => $booking->id,
        'amount' => 50000,
    ]);
});

it('uses the saved booking amount instead of a submitted amount', function () {
    Storage::fake('local');
    Storage::fake('public');

    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);

    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '13:00',
        'end_time' => '17:00',
        'amount' => 200000,
        'status' => 'approved',
    ]);

    $this->actingAs($employee)
        ->post(route('employee.payments.store', $booking), [
            'payment_proof' => UploadedFile::fake()->image('proof.png'),
            'amount' => 1,
        ])
        ->assertRedirect(route('employee.bookings.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('payments', [
        'booking_id' => $booking->id,
        'amount' => 200000,
        'status' => 'pending',
    ]);
});

it('preserves a stored legacy payment amount when a rejected proof is resubmitted', function () {
    Storage::fake('local');
    Storage::fake('public');

    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);

    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '13:00',
        'end_time' => '17:00',
        'amount' => 200000,
        'status' => 'approved',
    ]);
    $payment = Payment::create([
        'booking_id' => $booking->id,
        'amount' => 50000,
        'status' => 'rejected',
    ]);

    $this->actingAs($employee)
        ->post(route('employee.payments.store', $booking), [
            'payment_proof' => UploadedFile::fake()->image('proof.png'),
            'amount' => 999999,
        ])
        ->assertRedirect(route('employee.bookings.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'booking_id' => $booking->id,
        'amount' => 50000,
        'status' => 'pending',
    ]);
});

it('shows the saved booking amount consistently on employee and admin payment pages', function () {
    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);

    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '09:00',
        'end_time' => '12:00',
        'amount' => 150000,
        'status' => 'approved',
    ]);

    $this->actingAs($employee)
        ->get(route('employee.payments.create', $booking))
        ->assertOk()
        ->assertSee('Rp150.000');

    $this->actingAs($employee)
        ->get(route('employee.payments.index'))
        ->assertOk()
        ->assertSee('Rp150.000');

    Payment::create([
        'booking_id' => $booking->id,
        'amount' => 150000,
        'status' => 'pending',
    ]);

    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $this->actingAs($admin)
        ->get(route('admin.payments'))
        ->assertOk()
        ->assertSee('Rp150.000');
});

it('serves a payment proof only through the protected admin route', function () {
    Storage::fake('local');
    Storage::fake('public');
    Storage::disk('local')->put('payments/proof.png', UploadedFile::fake()->image('proof.png')->getContent());

    $employee = User::factory()->create();
    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);
    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'status' => 'approved',
    ]);
    $payment = Payment::create([
        'booking_id' => $booking->id,
        'amount' => 50000,
        'payment_proof' => 'payments/proof.png',
        'status' => 'pending',
    ]);

    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $this->get(route('admin.payments.proof', $payment))
        ->assertRedirect(route('login'));

    $this->actingAs($employee)
        ->get(route('admin.payments.proof', $payment))
        ->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $response = $this->actingAs($admin)
        ->get(route('admin.payments.proof', $payment))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->headers->get('Cache-Control'))
        ->toContain('private')
        ->toContain('no-store');

    Storage::disk('public')->put(
        'payments/legacy-proof.png',
        UploadedFile::fake()->image('legacy-proof.png')->getContent(),
    );
    $legacyPayment = Payment::create([
        'booking_id' => $booking->id,
        'amount' => 50000,
        'payment_proof' => 'payments/legacy-proof.png',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.payments.proof', $legacyPayment))
        ->assertOk();
});
