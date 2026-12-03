<?php

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createListFilteringUser(
    string $name,
    string $role = 'karyawan',
    string $registrationStatus = 'approved'
): User {
    $user = User::factory()->create(['name' => $name]);
    $user->forceFill([
        'role' => $role,
        'registration_status' => $registrationStatus,
    ])->save();

    return $user;
}

function createListFilteringRoom(string $name, array $attributes = []): Room
{
    return Room::create(array_merge([
        'name' => $name,
        'description' => 'Ruang untuk pertemuan tim.',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ], $attributes));
}

function createListFilteringBooking(User $user, Room $room, array $attributes = []): Booking
{
    return Booking::create(array_merge([
        'user_id' => $user->getKey(),
        'room_id' => $room->getKey(),
        'booking_date' => '2026-03-20',
        'start_time' => '10:00',
        'end_time' => '11:00',
        'amount' => 50000,
        'status' => 'pending',
    ], $attributes));
}

function createListFilteringPayment(Booking $booking, string $status, string $createdAt): Payment
{
    $payment = Payment::create([
        'booking_id' => $booking->getKey(),
        'amount' => 50000,
        'status' => $status,
    ]);

    $payment->forceFill([
        'created_at' => Carbon::parse($createdAt),
    ])->save();

    return $payment;
}

it('searches and paginates all admin directories while retaining the search query', function () {
    $admin = createListFilteringUser('Directory Admin', 'admin');

    for ($number = 1; $number <= 11; $number++) {
        $employee = createListFilteringUser('Needle Staff '.$number);
        $room = createListFilteringRoom('Needle Room '.$number);
        $booking = createListFilteringBooking($employee, $room);

        Payment::create([
            'booking_id' => $booking->getKey(),
            'amount' => 50000,
            'status' => 'pending',
        ]);

        Announcement::create([
            'title' => 'Needle announcement '.$number,
            'content' => 'Announcement for the team.',
        ]);
    }

    $this->actingAs($admin);

    $listPages = [
        ['admin.registrations', 'Menampilkan 1-10 dari 11 pendaftaran.'],
        ['admin.rooms.index', 'Menampilkan 1-10 dari 11 ruangan.'],
        ['admin.bookings', 'Menampilkan 1-10 dari 11 pemesanan.'],
        ['admin.payments', 'Menampilkan 1-10 dari 11 pembayaran.'],
        ['admin.announcements.index', 'Menampilkan 1-10 dari 11 pengumuman.'],
    ];

    foreach ($listPages as [$routeName, $summary]) {
        $this->get(route($routeName, ['search' => 'Needle']))
            ->assertOk()
            ->assertSeeText('Needle')
            ->assertSeeText($summary)
            ->assertSee('search=Needle&amp;page=2', false);
    }
});

it('searches and paginates employee rooms, bookings, and payment history', function () {
    $employee = createListFilteringUser('Current Employee');

    for ($number = 1; $number <= 11; $number++) {
        $room = createListFilteringRoom('Needle Employee Room '.$number);
        $booking = createListFilteringBooking($employee, $room);

        Payment::create([
            'booking_id' => $booking->getKey(),
            'amount' => 50000,
            'status' => 'pending',
        ]);
    }

    $otherEmployee = createListFilteringUser('Other Employee');
    $otherRoom = createListFilteringRoom('Other Employee Room');
    createListFilteringBooking($otherEmployee, $otherRoom);

    $this->actingAs($employee);

    $listPages = [
        ['employee.rooms', 'Menampilkan 1-10 dari 11 ruangan.'],
        ['employee.bookings.index', 'Menampilkan 1-10 dari 11 pemesanan.'],
        ['employee.payments.index', 'Menampilkan 1-10 dari 11 pemesanan.'],
    ];

    foreach ($listPages as [$routeName, $summary]) {
        $this->get(route($routeName, ['search' => 'Needle']))
            ->assertOk()
            ->assertSeeText('Needle')
            ->assertSeeText($summary)
            ->assertSee('search=Needle&amp;page=2', false);
    }

    $this->get(route('employee.bookings.index', ['search' => 'Other']))
        ->assertOk()
        ->assertSeeText('Tidak Ada Hasil Pencarian')
        ->assertDontSeeText('Other Employee Room');
});

it('filters registrations by status and sorts names while preserving pagination parameters', function () {
    $admin = createListFilteringUser('Registration Filter Admin', 'admin');

    for ($number = 1; $number <= 11; $number++) {
        createListFilteringUser(
            sprintf('Filter Staff %02d', $number),
            'karyawan',
            'pending'
        );
    }

    createListFilteringUser('Filter Staff Approved', 'karyawan', 'approved');
    createListFilteringUser('Other Pending Staff', 'karyawan', 'pending');

    $this->actingAs($admin)
        ->get(route('admin.registrations', [
            'search' => 'Filter',
            'status' => 'pending',
            'sort' => 'name_asc',
        ]))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pendaftaran.')
        ->assertSeeInOrder(['Filter Staff 01', 'Filter Staff 02'])
        ->assertDontSeeText('Filter Staff Approved')
        ->assertSee('search=Filter&amp;status=pending&amp;sort=name_asc&amp;page=2', false)
        ->assertSee('href="'.route('admin.registrations').'"', false);

    $this->get(route('admin.registrations'))
        ->assertOk()
        ->assertSeeText('dari 13 pendaftaran.');
});

it('filters and sorts room listings by availability and capacity for both roles', function () {
    $admin = createListFilteringUser('Room Filter Admin', 'admin');
    $employee = createListFilteringUser('Room Filter Employee');

    for ($number = 1; $number <= 11; $number++) {
        createListFilteringRoom(sprintf('Filter Room %02d', $number), [
            'capacity' => $number,
        ]);
    }

    createListFilteringRoom('Filter Room Maintenance', [
        'capacity' => 20,
        'status' => 'maintenance',
    ]);

    $filters = [
        'search' => 'Filter Room',
        'status' => 'available',
        'sort' => 'capacity_desc',
    ];

    $this->actingAs($admin)
        ->get(route('admin.rooms.index', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 ruangan.')
        ->assertSeeInOrder(['Filter Room 11', 'Filter Room 10'])
        ->assertDontSeeText('Filter Room Maintenance')
        ->assertSee('search=Filter%20Room', false)
        ->assertSee('status=available', false)
        ->assertSee('sort=capacity_desc', false)
        ->assertSee('page=2', false);

    $this->actingAs($employee)
        ->get(route('employee.rooms', $filters))
        ->assertOk()
        ->assertSeeInOrder(['Filter Room 11', 'Filter Room 10'])
        ->assertDontSeeText('Filter Room Maintenance');
});

it('combines admin and employee booking search, status, date range, sorting, and pagination', function () {
    $admin = createListFilteringUser('Booking Filter Admin', 'admin');
    $employee = createListFilteringUser('Booking Filter Staff');
    $otherEmployee = createListFilteringUser('Other Booking Staff');
    $room = createListFilteringRoom('Filter Booking Room');

    for ($number = 1; $number <= 11; $number++) {
        createListFilteringBooking($employee, $room, [
            'booking_date' => $number % 2 === 0 ? '2026-03-10' : '2026-03-11',
        ]);
    }

    createListFilteringBooking($employee, $room, [
        'booking_date' => '2026-03-10',
        'status' => 'approved',
    ]);
    createListFilteringBooking($employee, $room, [
        'booking_date' => '2026-03-12',
    ]);
    createListFilteringBooking($otherEmployee, $room, [
        'booking_date' => '2026-03-10',
    ]);

    $filters = [
        'search' => 'Filter Booking',
        'status' => 'pending',
        'date_from' => '2026-03-10',
        'date_to' => '2026-03-11',
        'sort' => 'oldest',
    ];

    $this->actingAs($admin)
        ->get(route('admin.bookings', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 12 pemesanan.')
        ->assertSee('search=Filter%20Booking', false)
        ->assertSee('status=pending', false)
        ->assertSee('date_from=2026-03-10', false)
        ->assertSee('date_to=2026-03-11', false)
        ->assertSee('sort=oldest', false)
        ->assertSee('page=2', false)
        ->assertSee('href="'.route('admin.bookings').'"', false);

    $this->actingAs($employee)
        ->get(route('employee.bookings.index', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pemesanan.')
        ->assertSeeInOrder(['10-03-2026', '11-03-2026'])
        ->assertSee('search=Filter%20Booking', false)
        ->assertSee('status=pending', false)
        ->assertSee('page=2', false);
});

it('filters admin and employee payment lists by status, dates, and ordering', function () {
    $admin = createListFilteringUser('Payment Filter Admin', 'admin');
    $employee = createListFilteringUser('Payment Filter Staff');
    $room = createListFilteringRoom('Filter Payment Room');

    for ($number = 1; $number <= 11; $number++) {
        $bookingDate = $number % 2 === 0 ? '2026-03-10' : '2026-03-11';
        $booking = createListFilteringBooking($employee, $room, [
            'booking_date' => $bookingDate,
        ]);

        createListFilteringPayment($booking, 'approved', $bookingDate);
    }

    $pendingBooking = createListFilteringBooking($employee, $room, [
        'booking_date' => '2026-03-10',
    ]);
    createListFilteringPayment($pendingBooking, 'pending', '2026-03-10');

    $outsideDateBooking = createListFilteringBooking($employee, $room, [
        'booking_date' => '2026-03-12',
    ]);
    createListFilteringPayment($outsideDateBooking, 'approved', '2026-03-12');

    createListFilteringBooking($employee, $room, [
        'booking_date' => '2026-03-11',
    ]);

    $filters = [
        'search' => 'Filter Payment',
        'status' => 'approved',
        'date_from' => '2026-03-10',
        'date_to' => '2026-03-11',
        'sort' => 'oldest',
    ];

    $this->actingAs($admin)
        ->get(route('admin.payments', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pembayaran.')
        ->assertSeeInOrder(['10-03-2026', '11-03-2026'])
        ->assertSee('search=Filter%20Payment', false)
        ->assertSee('status=approved', false)
        ->assertSee('date_from=2026-03-10', false)
        ->assertSee('date_to=2026-03-11', false)
        ->assertSee('sort=oldest', false)
        ->assertSee('page=2', false);

    $this->actingAs($employee)
        ->get(route('employee.payments.index', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pemesanan.')
        ->assertSeeInOrder(['10 Mar 2026', '11 Mar 2026'])
        ->assertSee('search=Filter%20Payment', false)
        ->assertSee('status=approved', false)
        ->assertSee('page=2', false);

    $this->get(route('employee.payments.index', [
        'search' => 'Filter Payment',
        'status' => 'unpaid',
    ]))
        ->assertOk()
        ->assertSeeText('Filter Payment Room')
        ->assertSeeText('Belum Dibayar')
        ->assertDontSeeText('Lakukan Pembayaran');
});

it('filters announcements by title or content, date range, and sort for both roles', function () {
    $olderAnnouncement = Announcement::create([
        'title' => 'Needle older update',
        'content' => 'Earlier notice.',
    ]);
    $olderAnnouncement->forceFill([
        'created_at' => now()->setDate(2026, 3, 10)->startOfDay(),
    ])->save();

    for ($number = 1; $number <= 9; $number++) {
        $announcement = Announcement::create([
            'title' => 'Needle range extra '.$number,
            'content' => 'Notice within requested dates.',
        ]);
        $announcement->forceFill([
            'created_at' => now()->setDate(2026, 3, 10)->startOfDay(),
        ])->save();
    }

    $newerAnnouncement = Announcement::create([
        'title' => 'Needle newer update',
        'content' => 'Later notice.',
    ]);
    $newerAnnouncement->forceFill([
        'created_at' => now()->setDate(2026, 3, 11)->startOfDay(),
    ])->save();

    $outsideRangeAnnouncement = Announcement::create([
        'title' => 'Needle outside range',
        'content' => 'Notice outside requested dates.',
    ]);
    $outsideRangeAnnouncement->forceFill([
        'created_at' => now()->setDate(2026, 3, 12)->startOfDay(),
    ])->save();

    $filters = [
        'search' => 'Needle',
        'date_from' => '2026-03-10',
        'date_to' => '2026-03-11',
        'sort' => 'oldest',
    ];

    $admin = createListFilteringUser('Announcement Admin', 'admin');
    $this->actingAs($admin)
        ->get(route('admin.announcements.index', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pengumuman.')
        ->assertSeeInOrder(['Needle older update', 'Needle range extra 1'])
        ->assertDontSeeText('Needle outside range')
        ->assertSee('name="date_from" value="2026-03-10"', false)
        ->assertSee('name="date_to" value="2026-03-11"', false)
        ->assertSee('name="sort"', false)
        ->assertSee('search=Needle&amp;date_from=2026-03-10&amp;date_to=2026-03-11&amp;sort=oldest&amp;page=2', false);

    $this->get(route('admin.announcements.index', [...$filters, 'page' => 2]))
        ->assertOk()
        ->assertSeeText('Needle newer update')
        ->assertDontSeeText('Needle outside range');

    $employee = createListFilteringUser('Announcement Employee');
    $this->actingAs($employee)
        ->get(route('employee.announcements.index', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 pengumuman.')
        ->assertSeeInOrder(['Needle older update', 'Needle range extra 1'])
        ->assertDontSeeText('Needle outside range')
        ->assertSee('search=Needle&amp;date_from=2026-03-10&amp;date_to=2026-03-11&amp;sort=oldest&amp;page=2', false);
});

it('rejects announcement date ranges where the end precedes the start', function () {
    $admin = createListFilteringUser('Date Filter Admin', 'admin');

    $this->actingAs($admin)
        ->get(route('admin.announcements.index', [
            'date_from' => '2026-03-12',
            'date_to' => '2026-03-10',
        ]))
        ->assertSessionHasErrors('date_to');
});

it('keeps admin and employee listing routes protected by their existing roles', function () {
    $admin = createListFilteringUser('Protected Admin', 'admin');
    $employee = createListFilteringUser('Protected Employee');

    $this->actingAs($admin)
        ->get(route('employee.rooms'))
        ->assertForbidden();

    $this->actingAs($employee)
        ->get(route('admin.registrations'))
        ->assertForbidden();
});

it('filters and paginates dashboard booking tables without crossing employee ownership', function () {
    $admin = createListFilteringUser('Dashboard Filter Admin', 'admin');
    $employee = createListFilteringUser('Dashboard Filter Employee');
    $otherEmployee = createListFilteringUser('Other Dashboard Employee');
    $room = createListFilteringRoom('Dashboard Filter Room');

    for ($number = 1; $number <= 11; $number++) {
        createListFilteringBooking($employee, $room, [
            'booking_date' => '2026-03-10',
        ]);
    }

    createListFilteringBooking($otherEmployee, $room, [
        'booking_date' => '2026-03-10',
    ]);

    $filters = [
        'search' => 'Dashboard Filter',
        'status' => 'pending',
        'date_from' => '2026-03-10',
        'date_to' => '2026-03-10',
        'sort' => 'oldest',
    ];

    $this->actingAs($admin)
        ->get(route('admin.dashboard', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 12 booking.')
        ->assertSee('search=Dashboard%20Filter', false)
        ->assertSee('status=pending', false)
        ->assertSee('date_from=2026-03-10', false)
        ->assertSee('sort=oldest', false)
        ->assertSee('page=2', false)
        ->assertSee('href="'.route('admin.dashboard').'"', false);

    $this->actingAs($employee)
        ->get(route('employee.dashboard', $filters))
        ->assertOk()
        ->assertSeeText('Menampilkan 1-10 dari 11 booking.')
        ->assertSee('search=Dashboard%20Filter', false)
        ->assertSee('status=pending', false)
        ->assertSee('page=2', false);
});

it('rejects unsupported status and sort parameters', function () {
    $admin = createListFilteringUser('Whitelist Filter Admin', 'admin');

    $this->actingAs($admin)
        ->get(route('admin.rooms.index', [
            'status' => 'deleted',
            'sort' => 'name;drop',
        ]))
        ->assertSessionHasErrors(['status', 'sort']);
});
