<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Performance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function index(Request $request): View
    {
        $filterValidator = Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
        ], [
            'search.max' => 'Pencarian maksimal 100 karakter.',
            'event_date.date' => 'Tanggal kegiatan tidak valid.',
        ]);
        $validatedFilters = $filterValidator->passes() ? $filterValidator->validated() : [];
        $search = trim($validatedFilters['search'] ?? '');
        $eventDate = $validatedFilters['event_date'] ?? '';
        $filterErrors = $filterValidator->errors();

        $performances = Performance::withCount('performanceMembers')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($eventDate !== '', fn ($query) => $query->whereDate('event_date', $eventDate))
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.performances.index', compact('performances', 'search', 'eventDate', 'filterErrors'));
    }

    public function create(): View
    {
        return view('admin.performances.create', ['performance' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $this->validatePerformanceData($request);
        $validatedData['created_by'] = Auth::id();
        $performance = Performance::create($validatedData);

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', 'Pertunjukan berhasil ditambahkan.');
    }

    public function show(Performance $performance): View
    {
        $performance->load([
            'creator',
            'performanceMembers.member.user',
            'performanceMembers.member.group',
        ]);
        $members = Member::with(['user', 'group'])->orderBy('id')->get();
        $registeredMemberIds = $performance->performanceMembers->pluck('member_id');
        $availableMembers = $members->reject(
            fn (Member $member): bool => $registeredMemberIds->contains($member->id),
        );
        $availableGroups = $availableMembers
            ->filter(fn (Member $member): bool => $member->group !== null)
            ->groupBy('group_id')
            ->map(function ($groupMembers) {
                $group = $groupMembers->first()->group;

                return (object) [
                    'id' => $group->id,
                    'name' => $group->name,
                    'available_count' => $groupMembers->count(),
                ];
            })
            ->sortBy('name')
            ->values();

        return view('admin.performances.show', compact('performance', 'members', 'availableMembers', 'availableGroups'));
    }

    public function edit(Performance $performance): View
    {
        return view('admin.performances.edit', compact('performance'));
    }

    public function update(Request $request, Performance $performance): RedirectResponse
    {
        $validatedData = $this->validatePerformanceData($request);
        unset($validatedData['created_by']);
        $performance->update($validatedData);

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', 'Pertunjukan berhasil diperbarui.');
    }

    public function destroy(Performance $performance): RedirectResponse
    {
        $performance->delete();

        return redirect()->route('admin.performances.index')
            ->with('success', 'Pertunjukan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePerformanceData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'result_name' => ['nullable', 'string', 'max:255'],
            'result_description' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Judul pertunjukan wajib diisi.',
            'title.max' => 'Judul pertunjukan maksimal 255 karakter.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Tanggal kegiatan tidak valid.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'description.max' => 'Deskripsi kegiatan maksimal 5.000 karakter.',
            'result_name.max' => 'Nama hasil tim maksimal 255 karakter.',
            'result_description.max' => 'Deskripsi hasil tim maksimal 255 karakter.',
        ]);
    }
}
