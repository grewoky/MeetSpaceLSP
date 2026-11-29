<?php

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the admin sidebar with one active item on direct page loads', function () {
    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $room = Room::create([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ]);

    $announcement = Announcement::create([
        'title' => 'Informasi Ruang',
        'content' => 'Informasi untuk karyawan.',
    ]);

    $pages = [
        ['admin.dashboard', []],
        ['admin.registrations', []],
        ['admin.rooms.index', []],
        ['admin.rooms.create', []],
        ['admin.rooms.edit', [$room]],
        ['admin.bookings', []],
        ['admin.payments', []],
        ['admin.announcements.index', []],
        ['admin.announcements.create', []],
        ['admin.announcements.edit', [$announcement]],
    ];

    foreach ($pages as [$routeName, $parameters]) {
        $response = $this->actingAs($admin)
            ->get(route($routeName, $parameters))
            ->assertOk()
            ->assertSee('admin-sidebar', false)
            ->assertSee('admin-topbar', false);

        expect(substr_count($response->getContent(), 'class="admin-nav-link active"'))
            ->toBe(1);
    }
});

it('renders the employee sidebar with one active item on direct page loads', function () {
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
        'booking_date' => '2026-12-01',
        'start_time' => '10:00',
        'end_time' => '12:00',
        'status' => 'approved',
    ]);

    $pages = [
        ['employee.dashboard', []],
        ['employee.rooms', []],
        ['employee.bookings.create', []],
        ['employee.bookings.index', []],
        ['employee.payments.index', []],
        ['employee.payments.create', [$booking]],
        ['employee.announcements.index', []],
    ];

    foreach ($pages as [$routeName, $parameters]) {
        $response = $this->actingAs($employee)
            ->get(route($routeName, $parameters))
            ->assertOk()
            ->assertSee('employee-sidebar', false)
            ->assertSee('employee-topbar', false);

        expect(substr_count($response->getContent(), 'class="employee-nav-link active"'))
            ->toBe(1);
    }
});
