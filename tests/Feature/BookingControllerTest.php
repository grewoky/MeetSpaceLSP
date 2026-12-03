<?php

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createBookingTestEmployeeAndRoom(): array
{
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

    return [$employee, $room];
}

it('rejects a booking whose start time has already passed in WIB', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->from(route('employee.bookings.create'))
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-20',
            'start_time' => '09:00',
            'duration' => 1,
        ])
        ->assertRedirect(route('employee.bookings.create'))
        ->assertSessionHasErrors([
            'start_time' => 'Jam mulai pemesanan harus lebih dari waktu saat ini.',
        ]);

    $this->assertDatabaseCount('bookings', 0);
});

it('renders the booking date minimum and hourly start options in WIB', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->get(route('employee.bookings.create'))
        ->assertOk()
        ->assertSee('min="2026-03-20"', false)
        ->assertSee('value="08:00"', false)
        ->assertSee('value="21:00"', false)
        ->assertSee('data-current-time-wib="10:00"', false)
        ->assertSee('Tarif Rp50.000 per jam.');
});

it('preselects the room opened from the employee room list', function () {
    [$employee, $firstRoom] = createBookingTestEmployeeAndRoom();
    $secondRoom = Room::create([
        'name' => 'Ruang Diskusi',
        'description' => 'Ruang untuk diskusi',
        'capacity' => 6,
        'location' => 'Lantai 3',
        'status' => 'available',
    ]);

    $this->actingAs($employee)
        ->get(route('employee.rooms'))
        ->assertOk()
        ->assertSee(route('employee.bookings.create', ['room_id' => $firstRoom->id]), false)
        ->assertSee(route('employee.bookings.create', ['room_id' => $secondRoom->id]), false);

    $this->get(route('employee.bookings.create', ['room_id' => $secondRoom->id]))
        ->assertOk()
        ->assertSee('<option value="'.$secondRoom->id.'" selected>', false)
        ->assertDontSee('<option value="'.$firstRoom->id.'" selected', false);
});

it('accepts a future booking start later today in WIB', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-20',
            'start_time' => '11:00',
            'duration' => 1,
        ])
        ->assertRedirect(route('employee.dashboard'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'booking_date' => '2026-03-20',
        'start_time' => '11:00:00',
        'end_time' => '12:00:00',
        'amount' => 50000,
    ]);
});

it('creates and prices bookings according to their selected duration', function (string $startTime, int $duration, string $endTime, int $amount) {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-21',
            'start_time' => $startTime,
            'duration' => $duration,
        ])
        ->assertRedirect(route('employee.dashboard'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('bookings', [
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => $startTime.':00',
        'end_time' => $endTime,
        'amount' => $amount,
        'status' => 'pending',
    ]);
})->with([
    '08:00 to 09:00' => ['08:00', 1, '09:00:00', 50000],
    '08:00 to 10:00' => ['08:00', 2, '10:00:00', 100000],
    '09:00 to 12:00' => ['09:00', 3, '12:00:00', 150000],
    '13:00 to 17:00' => ['13:00', 4, '17:00:00', 200000],
]);

it('allows a booking that ends exactly at 22:00', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-21',
            'start_time' => '18:00',
            'duration' => 4,
        ])
        ->assertRedirect(route('employee.dashboard'));

    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'start_time' => '18:00:00',
        'end_time' => '22:00:00',
        'amount' => 200000,
    ]);
});

it('rejects starts outside operating hours and durations beyond closing', function (string $startTime, int $duration, string $errorField) {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->from(route('employee.bookings.create'))
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-21',
            'start_time' => $startTime,
            'duration' => $duration,
        ])
        ->assertRedirect(route('employee.bookings.create'))
        ->assertSessionHasErrors($errorField);

    $this->assertDatabaseCount('bookings', 0);
})->with([
    'before opening' => ['07:00', 1, 'start_time'],
    'after latest start' => ['22:00', 1, 'start_time'],
    'non-hour interval' => ['08:30', 1, 'start_time'],
    'ends after closing' => ['21:00', 2, 'duration'],
]);

it('rejects past dates and past start times today', function (string $bookingDate, string $startTime, string $errorField) {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $this->actingAs($employee)
        ->from(route('employee.bookings.create'))
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => $bookingDate,
            'start_time' => $startTime,
            'duration' => 1,
        ])
        ->assertRedirect(route('employee.bookings.create'))
        ->assertSessionHasErrors($errorField);

    $this->assertDatabaseCount('bookings', 0);
})->with([
    'yesterday' => ['2026-03-19', '21:00', 'booking_date'],
    'earlier today' => ['2026-03-20', '09:00', 'start_time'],
]);

it('rejects overlaps with pending and approved bookings', function (string $status) {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'amount' => 100000,
        'status' => $status,
    ]);

    $this->actingAs($employee)
        ->from(route('employee.bookings.create'))
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-21',
            'start_time' => '11:00',
            'duration' => 1,
        ])
        ->assertRedirect(route('employee.bookings.create'))
        ->assertSessionHasErrors('start_time');

    $this->assertDatabaseCount('bookings', 1);
})->with([
    'pending' => 'pending',
    'approved' => 'approved',
]);

it('allows a new booking when the overlapping booking was rejected', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();

    Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'amount' => 100000,
        'status' => 'rejected',
    ]);

    $this->actingAs($employee)
        ->post(route('employee.bookings.store'), [
            'room_id' => $room->id,
            'booking_date' => '2026-03-21',
            'start_time' => '11:00',
            'duration' => 1,
        ])
        ->assertRedirect(route('employee.dashboard'))
        ->assertSessionHas('success');

    $this->assertDatabaseCount('bookings', 2);
});

it('shows the saved booking amount on employee and admin dashboards and histories', function () {
    $this->travelTo(Carbon::parse('2026-03-20 10:00:00', 'Asia/Jakarta'));

    [$employee, $room] = createBookingTestEmployeeAndRoom();
    Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '13:00',
        'end_time' => '17:00',
        'amount' => 200000,
        'status' => 'approved',
    ]);

    $this->actingAs($employee)
        ->get(route('employee.dashboard'))
        ->assertOk()
        ->assertSee('Rp200.000');

    $this->actingAs($employee)
        ->get(route('employee.bookings.index'))
        ->assertOk()
        ->assertSee('Rp200.000');

    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Rp200.000');

    $this->actingAs($admin)
        ->get(route('admin.bookings'))
        ->assertOk()
        ->assertSee('Rp200.000');
});

it('keeps the existing default amount for legacy bookings without a saved price', function () {
    [$employee, $room] = createBookingTestEmployeeAndRoom();

    $booking = Booking::create([
        'user_id' => $employee->id,
        'room_id' => $room->id,
        'booking_date' => '2026-03-21',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'status' => 'approved',
    ]);

    expect($booking->amountForDisplay())->toBe('50000');
});
