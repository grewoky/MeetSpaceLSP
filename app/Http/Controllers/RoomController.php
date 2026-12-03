<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    // Menampilkan seluruh data ruangan
    public function index(Request $request): View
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

        return view('admin.rooms.index', compact('rooms'));
    }

    // Menampilkan form tambah ruangan
    public function create(): View
    {
        return view('admin.rooms.create');
    }

    // Menyimpan data ruangan baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:available,maintenance',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    // Menampilkan form edit ruangan
    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    // Memperbarui data ruangan
    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:available,maintenance',
        ]);

        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }

            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    // Menghapus data ruangan
    public function destroy(Room $room): RedirectResponse
    {
        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
