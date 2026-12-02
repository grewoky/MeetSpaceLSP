<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('renders the admin summary and working management links', function () {
    $admin = new User;
    $admin->name = 'Nadia Admin';

    Auth::shouldReceive('user')->andReturn($admin);

    $html = view('admin.dashboard', [
        'totalEmployees' => 12,
        'pendingRegistrations' => 3,
        'approvedRegistrations' => 9,
        'latestBookings' => collect(),
    ])->render();

    expect($html)
        ->toContain('Nadia Admin')
        ->toContain('12')
        ->toContain('3')
        ->toContain('9')
        ->toContain('admin-shell d-lg-flex')
        ->toContain('row g-4 admin-dashboard-grid')
        ->toContain('<div class="col-lg-8">')
        ->toContain('<div class="col-lg-4">')
        ->toContain('/admin/rooms')
        ->toContain('/admin/bookings')
        ->toContain('/admin/payments')
        ->toContain('/admin/announcements');
});
