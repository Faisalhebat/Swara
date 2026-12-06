<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Performance;
use App\Models\PerformanceMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PerformanceMemberController extends Controller
{
    public function store(Request $request, Performance $performance): RedirectResponse
    {
        $validatedData = $request->validate([
            'member_id' => [
                'required',
                'integer',
                'exists:members,id',
                Rule::unique('performance_members', 'member_id')
                    ->where('performance_id', $performance->id),
            ],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'member_id.unique' => 'Anggota tersebut sudah terdaftar pada pertunjukan ini.',
        ]);

        PerformanceMember::create([
            'performance_id' => $performance->id,
            'member_id' => $validatedData['member_id'],
        ]);

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function destroy(Performance $performance, PerformanceMember $performanceMember): RedirectResponse
    {
        $performanceMember->delete();

        return redirect()->route('admin.performances.show', $performance)
            ->with('success', 'Peserta berhasil dihapus dari pertunjukan.');
    }
}
