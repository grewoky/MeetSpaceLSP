<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Menampilkan dashboard Karyawan.
     */
    public function dashboard(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        $latestBookings = Booking::with(['room', 'payment'])
            ->where('user_id', $request->user()->id)
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->whereHas('room', function (Builder $roomQuery) use ($pattern): void {
                        $roomQuery->where('name', 'like', $pattern)
                            ->orWhere('location', 'like', $pattern);
                    })->orWhere('booking_date', 'like', $pattern);
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('booking_date', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('booking_date', '<=', $dateTo);
            })
            ->orderBy('booking_date', $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('employee.dashboard', compact('latestBookings'));
    }

    // Menampilkan daftar ruangan untuk karyawan
    public function rooms(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:available,maintenance'],
            'sort' => ['nullable', 'in:newest,oldest,name_asc,name_desc,capacity_asc,capacity_desc'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        [$sortColumn, $sortDirection] = match ($sort) {
            'oldest' => ['created_at', 'asc'],
            'name_asc' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
            'capacity_asc' => ['capacity', 'asc'],
            'capacity_desc' => ['capacity', 'desc'],
            default => ['created_at', 'desc'],
        };

        $rooms = Room::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->where('name', 'like', $pattern)
                        ->orWhere('location', 'like', $pattern)
                        ->orWhere('description', 'like', $pattern)
                        ->orWhere('capacity', 'like', $pattern);
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->orderBy($sortColumn, $sortDirection)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('employee.rooms', compact('rooms'));
    }
}
