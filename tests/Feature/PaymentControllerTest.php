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
        ])
        ->assertRedirect(route('employee.bookings.index'))
        ->assertSessionHas('success');

    $payment = Payment::where('booking_id', $booking->id)->firstOrFail();

    expect(Storage::disk('local')->exists($payment->payment_proof))->toBeTrue();
    expect(Storage::disk('public')->exists($payment->payment_proof))->toBeFalse();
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
