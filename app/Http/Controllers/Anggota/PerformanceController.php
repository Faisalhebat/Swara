<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Performance;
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
            'filter' => ['nullable', 'in:all,upcoming,completed,participating'],
        ], [
            'search.max' => 'Pencarian maksimal 100 karakter.',
            'event_date.date' => 'Tanggal kegiatan tidak valid.',
            'filter.in' => 'Filter pertunjukan tidak valid.',
        ]);
        $validatedFilters = $filterValidator->passes() ? $filterValidator->validated() : [];
        $search = trim($validatedFilters['search'] ?? '');
        $eventDate = $validatedFilters['event_date'] ?? '';
        $filter = $validatedFilters['filter'] ?? 'all';
        $filterErrors = $filterValidator->errors();
        $member = Auth::user()->member;
        $today = now()->toDateString();

        $performances = Performance::with([
            'performanceMembers' => fn ($query) => $query->where('member_id', $member?->id),
        ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($eventDate !== '', fn ($query) => $query->whereDate('event_date', $eventDate))
            ->when($filter === 'upcoming', fn ($query) => $query->whereDate('event_date', '>=', $today))
            ->when($filter === 'completed', fn ($query) => $query->whereDate('event_date', '<', $today))
            ->when($filter === 'participating', function ($query) use ($member): void {
                $query->whereHas('performanceMembers', fn ($memberQuery) => $memberQuery->where('member_id', $member?->id ?? 0));
            })
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.performances.index', compact(
            'performances',
            'search',
            'eventDate',
            'filter',
            'filterErrors',
            'member',
            'today',
        ));
    }

    public function show(Performance $performance): View
    {
        $member = Auth::user()->member;
        $member?->load(['user', 'group']);
        $performance->load([
            'performanceMembers.member.user',
            'performanceMembers.member.group',
        ]);
        $participation = $performance->performanceMembers->firstWhere('member_id', $member?->id);

        return view('anggota.performances.show', compact('performance', 'member', 'participation'));
    }
}
