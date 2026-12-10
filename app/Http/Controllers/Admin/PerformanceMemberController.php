<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Performance;
use App\Models\PerformanceMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PerformanceMemberController extends Controller
{
    public function store(Request $request, Performance $performance): RedirectResponse
    {
        $validatedData = $request->validate([
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:members,id'],
        ], [
            'group_id.exists' => 'Kelompok yang dipilih tidak ditemukan.',
            'member_id.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'member_ids.array' => 'Format pilihan anggota tidak valid.',
            'member_ids.*.exists' => 'Ada anggota yang dipilih tidak ditemukan.',
        ]);

        $targetMemberIds = collect();

        if (! empty($validatedData['group_id'])) {
            $groupMemberIds = Member::where('group_id', $validatedData['group_id'])->pluck('id');
            $targetMemberIds = $targetMemberIds->merge($groupMemberIds);
        }

        if (! empty($validatedData['member_ids'])) {
            $targetMemberIds = $targetMemberIds->merge($validatedData['member_ids']);
        }

        if (! empty($validatedData['member_id'])) {
            $targetMemberIds->push($validatedData['member_id']);
        }

        $targetMemberIds = $targetMemberIds->map(fn ($id) => (int) $id)->unique()->values();

        if ($targetMemberIds->isEmpty()) {
            return redirect()->route('admin.performances.show', $performance)
                ->withErrors(['member_ids' => 'Pilih minimal satu anggota atau kelompok untuk ditambahkan.']);
        }

        $existingMemberIds = PerformanceMember::where('performance_id', $performance->id)
            ->whereIn('member_id', $targetMemberIds)
            ->pluck('member_id');

        $newMemberIds = $targetMemberIds->diff($existingMemberIds);

        if ($newMemberIds->isEmpty()) {
            return redirect()->route('admin.performances.show', $performance)
                ->withErrors(['member_ids' => 'Semua anggota yang dipilih sudah terdaftar pada pertunjukan ini.']);
        }

        foreach ($newMemberIds as $memberId) {
            PerformanceMember::create([
                'performance_id' => $performance->id,
                'member_id' => $memberId,
            ]);
        }

        $addedCount = $newMemberIds->count();
        $message = $addedCount === 1
            ? 'Peserta berhasil ditambahkan.'
            : "{$addedCount} peserta berhasil ditambahkan.";

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', $message);
    }

    public function destroy(Performance $performance, PerformanceMember $performanceMember): RedirectResponse
    {
        $performanceMember->delete();

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', 'Peserta berhasil dihapus dari pertunjukan.');
    }
}
