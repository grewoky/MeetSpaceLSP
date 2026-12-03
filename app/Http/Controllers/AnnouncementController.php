<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    // Menampilkan daftar pengumuman untuk admin
    public function index(Request $request): View
    {
        $announcements = $this->filteredAnnouncements($request);

        return view('admin.announcements.index', compact('announcements'));
    }

    // Menampilkan daftar pengumuman untuk karyawan
    public function employeeIndex(Request $request): View
    {
        $announcements = $this->filteredAnnouncements($request);

        return view('employee.announcements.index', compact('announcements'));
    }

    /**
     * @return LengthAwarePaginator<int, Announcement>
     */
    private function filteredAnnouncements(Request $request): LengthAwarePaginator
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:recent,oldest'],
        ]);

        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'recent';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        return Announcement::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->where('title', 'like', $pattern)
                        ->orWhere('content', 'like', $pattern);
                });
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();
    }

    // Menampilkan formulir tambah pengumuman
    public function create(): View
    {
        return view('admin.announcements.create');
    }

    // Menyimpan pengumuman baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        Announcement::create($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    // Menampilkan formulir edit pengumuman
    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    // Memperbarui pengumuman
    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }

            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    // Menghapus pengumuman
    public function destroy(Announcement $announcement): RedirectResponse
    {
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
