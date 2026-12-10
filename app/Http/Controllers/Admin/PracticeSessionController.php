<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeSession;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PracticeSessionController extends Controller
{
    /**
     * Display a listing of practice sessions.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $date = $request->string('date')->trim()->value();
        $sort = $request->input('sort') === 'desc' ? 'desc' : 'asc';

        $sessions = PracticeSession::withCount([
            'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($date !== '', fn ($query) => $query->whereDate('practice_date', $date))
            ->orderBy('practice_date', $sort)
            ->paginate(10)
            ->withQueryString();

        return view('admin.practice-sessions.index', compact('sessions', 'search', 'date', 'sort'));
    }

    /**
     * Show the form for creating a new practice session.
     */
    public function create(): View
    {
        $defaultDate = now()->isWednesday()
            ? now()->toDateString()
            : now()->next(Carbon::WEDNESDAY)->toDateString();

        return view('admin.practice-sessions.create', compact('defaultDate'));
    }

    /**
     * Store a newly created practice session in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'practice_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'end_time.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
        ]);

        $validated['created_by'] = Auth::id();

        PracticeSession::create($validated);

        return redirect()->route('admin.practice-sessions.index')
            ->with('success', 'Jadwal latihan berhasil ditambahkan.');
    }

    /**
     * Display the specified practice session.
     */
    public function show(PracticeSession $practiceSession): View
    {
        $practiceSession->load(['creator', 'attendances.member.user', 'attendances.member.group']);

        return view('admin.practice-sessions.show', compact('practiceSession'));
    }

    /**
     * Show the form for editing the specified practice session.
     */
    public function edit(PracticeSession $practiceSession): View
    {
        return view('admin.practice-sessions.edit', compact('practiceSession'));
    }

    /**
     * Update the specified practice session in storage.
     */
    public function update(Request $request, PracticeSession $practiceSession): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'practice_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'end_time.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
        ]);

        $practiceSession->update($validated);

        return redirect()->route('admin.practice-sessions.index')
            ->with('success', 'Jadwal latihan berhasil diperbarui.');
    }

    /**
     * Remove the specified practice session from storage.
     */
    public function destroy(PracticeSession $practiceSession): RedirectResponse
    {
        $practiceSession->delete();

        return redirect()->route('admin.practice-sessions.index')
            ->with('success', 'Jadwal latihan berhasil dihapus.');
    }

    /**
     * Update the status of the specified practice session (scheduled, holiday, no_activity).
     */
    public function updateStatus(Request $request, PracticeSession $practiceSession): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['scheduled', 'holiday', 'no_activity'])],
        ]);

        $practiceSession->update([
            'status' => $validated['status'],
        ]);

        $labels = [
            'scheduled' => 'Terjadwal (Aktif)',
            'holiday' => 'Libur',
            'no_activity' => 'Tidak Ada Kegiatan',
        ];

        return redirect()->back()
            ->with('success', 'Status sesi latihan berhasil diubah menjadi: ' . $labels[$validated['status']] . '.');
    }
}
