<?php

use App\Models\Announcement;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createWelcomePageRoom(array $attributes = []): Room
{
    return Room::create(array_merge([
        'name' => 'Ruang Kolaborasi',
        'description' => 'Ruang untuk rapat bersama tim.',
        'capacity' => 8,
        'location' => 'Lantai 2',
        'status' => 'available',
    ], $attributes));
}

function createWelcomePageAnnouncement(array $attributes = []): Announcement
{
    return Announcement::create(array_merge([
        'title' => 'Informasi MeetSpace',
        'content' => 'Informasi terbaru untuk pengguna MeetSpace.',
    ], $attributes));
}

it('shows database announcements and rooms to guests', function () {
    $announcement = createWelcomePageAnnouncement([
        'title' => 'Jadwal Pemeliharaan',
        'content' => str_repeat('Informasi pemeliharaan ruang. ', 12),
        'image' => 'announcements/maintenance.jpg',
    ]);
    $announcement->forceFill(['created_at' => now()->setDate(2026, 12, 1)])->save();

    createWelcomePageRoom([
        'name' => 'Ruang Tersedia',
        'image' => 'rooms/available.jpg',
    ]);
    createWelcomePageRoom([
        'name' => 'Ruang Perawatan',
        'location' => 'Lantai 1',
        'status' => 'maintenance',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('Pilihan Ruangan Meeting')
        ->assertSeeText('Pengumuman Terbaru')
        ->assertSeeText('Jadwal Pemeliharaan')
        ->assertSeeText('Dipublikasikan')
        ->assertSeeText('Ruang Tersedia')
        ->assertSeeText('Ruang Perawatan')
        ->assertSeeText('Tersedia')
        ->assertSeeText('Tidak Tersedia')
        ->assertSeeText('Kapasitas 8 orang')
        ->assertSee(asset('storage/rooms/available.jpg'), false)
        ->assertSee(asset('storage/announcements/maintenance.jpg'), false)
        ->assertSeeText('Foto belum tersedia')
        ->assertSee(route('login'), false)
        ->assertDontSee('Pesan Ruangan')
        ->assertDontSee(str_repeat('Informasi pemeliharaan ruang. ', 12), false);
});

it('shows friendly empty states when the database has no announcements or rooms', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('Belum ada pilihan ruangan')
        ->assertSeeText('Belum ada pengumuman terbaru');
});

it('limits previews to six and orders available rooms and recent announcements first', function () {
    for ($number = 1; $number <= 7; $number++) {
        $announcement = createWelcomePageAnnouncement([
            'title' => 'Pengumuman '.$number,
        ]);
        $announcement->forceFill([
            'created_at' => now()->subDays(7 - $number),
        ])->save();
    }

    createWelcomePageRoom([
        'name' => 'A Ruang Perawatan',
        'status' => 'maintenance',
    ]);

    for ($number = 1; $number <= 7; $number++) {
        createWelcomePageRoom([
            'name' => sprintf('Ruang Tersedia %02d', $number),
        ]);
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            'Pengumuman 7',
            'Pengumuman 6',
            'Pengumuman 5',
            'Pengumuman 4',
            'Pengumuman 3',
            'Pengumuman 2',
        ])
        ->assertDontSee('Pengumuman 1')
        ->assertSeeInOrder([
            'Ruang Tersedia 01',
            'Ruang Tersedia 02',
            'Ruang Tersedia 03',
            'Ruang Tersedia 04',
            'Ruang Tersedia 05',
            'Ruang Tersedia 06',
        ])
        ->assertDontSee('Ruang Tersedia 07')
        ->assertDontSee('A Ruang Perawatan')
        ->assertSeeText('Lihat Semua Pengumuman')
        ->assertSee(route('login'), false);
});

it('renders the navbar links, section anchors, and responsive toggler', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('Beranda')
        ->assertSeeText('Tentang Kami')
        ->assertSeeText('Ruangan')
        ->assertSeeText('Pengumuman')
        ->assertSeeText('Login')
        ->assertSeeText('Daftar')
        ->assertSee('class="navbar navbar-expand-lg navbar-light bg-white ms-public-navbar sticky-top"', false)
        ->assertSee('data-bs-toggle="collapse"', false)
        ->assertSee('data-bs-target="#msPublicNavbar"', false)
        ->assertSee('href="#beranda"', false)
        ->assertSee('href="#tentang-kami"', false)
        ->assertSee('href="#pilihan-ruangan"', false)
        ->assertSee('href="#pengumuman-terbaru"', false)
        ->assertSee('id="beranda"', false)
        ->assertSee('id="tentang-kami"', false)
        ->assertSee('id="pilihan-ruangan"', false)
        ->assertSee('id="pengumuman-terbaru"', false)
        ->assertSee(route('login'), false)
        ->assertSee(route('register'), false);
});

it('renders the supplied meeting room video with accessible playback controls', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(asset('videos/meeting_room2.mp4'), false)
        ->assertSee('controls', false)
        ->assertSee('playsinline', false)
        ->assertSee('preload="metadata"', false)
        ->assertSee(asset('images/meeting-room-poster.jpg'), false);
});

it('routes full-list links to pages available for the signed-in role', function () {
    for ($number = 1; $number <= 7; $number++) {
        createWelcomePageAnnouncement([
            'title' => 'Pengumuman Navigasi '.$number,
        ]);
    }

    $employee = User::factory()->create();
    $employee->forceFill([
        'role' => 'karyawan',
        'registration_status' => 'approved',
    ])->save();

    $this->actingAs($employee)
        ->get(route('home'))
        ->assertOk()
        ->assertSee(route('employee.rooms'), false)
        ->assertSee(route('employee.announcements.index'), false);

    $admin = User::factory()->create();
    $admin->forceFill([
        'role' => 'admin',
        'registration_status' => 'approved',
    ])->save();

    $this->actingAs($admin)
        ->get(route('home'))
        ->assertOk()
        ->assertSee(route('admin.rooms.index'), false)
        ->assertSee(route('admin.announcements.index'), false);
});
