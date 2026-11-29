<?php

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rejects a booking whose start time has already passed today', function () {
    $this->travelTo(now()->setDate(2026, 3, 20)->setTime(10, 0));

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

    $this->actingAs($employee)
        ->from(route('employee.bookings.create'))
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-20',
            'start_time' => '09:00',
        ])
        ->assertRedirect(route('employee.bookings.create'))
        ->assertSessionHasErrors([
            'start_time' => 'Jam mulai pemesanan harus lebih dari waktu saat ini.',
        ]);

    $this->assertDatabaseCount('bookings', 0);
});

it('creates a booking when its start time is still in the future', function () {
    $this->travelTo(now()->setDate(2026, 3, 20)->setTime(10, 0));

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

    $this->actingAs($employee)
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-20',
            'start_time' => '11:00',
        ])
        ->assertRedirect(route('employee.dashboard'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('bookings', [
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-20',
        'start_time' => '11:00:00',
        'end_time' => '13:00:00',
        'status' => 'pending',
    ]);
});
