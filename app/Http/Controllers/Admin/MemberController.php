<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Display a listing of members.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $groupId = $request->integer('group_id');
        $status = $request->string('status')->trim()->value();

        $members = Member::with(['user', 'group'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($groupId > 0, fn ($query) => $query->where('group_id', $groupId))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('membership_status', $status))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $groups = Group::orderBy('name')->get();

        return view('admin.members.index', compact('members', 'groups', 'search', 'groupId', 'status'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create(): View
    {
        $groups = Group::orderBy('name')->get();

        return view('admin.members.create', compact('groups'));
    }

    /**
     * Store a newly created member and user account in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['anggota', 'pengurus'])],
            'student_number' => ['nullable', 'string', 'max:50', 'unique:members,student_number'],
            'class' => ['nullable', 'string', 'max:50'],
            'group_id' => ['required', 'exists:groups,id'],
            'membership_status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            Member::create([
                'user_id' => $user->id,
                'group_id' => $validated['group_id'],
                'student_number' => $validated['student_number'] ?? null,
                'class' => $validated['class'] ?? null,
                'membership_status' => $validated['membership_status'],
            ]);

            DB::commit();

            return redirect()->route('admin.members.index')
                ->with('success', 'Data anggota dan akun berhasil ditambahkan.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data anggota. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified member.
     */
    public function show(Member $member): View
    {
        $member->load([
            'user',
            'group',
            'attendances' => fn ($q) => $q->with('practiceSession')->latest(),
            'skillAssessments' => fn ($q) => $q->with('assessor')->latest('assessment_date'),
        ]);

        $attendanceCounts = [
            'present' => $member->attendances->where('status', 'present')->count(),
            'sick' => $member->attendances->where('status', 'sick')->count(),
            'permitted' => $member->attendances->where('status', 'permitted')->count(),
            'absent' => $member->attendances->where('status', 'absent')->count(),
        ];

        return view('admin.members.show', compact('member', 'attendanceCounts'));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Member $member): View
    {
        $member->load(['user', 'group']);
        $groups = Group::orderBy('name')->get();

        return view('admin.members.edit', compact('member', 'groups'));
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['anggota', 'pengurus'])],
            'student_number' => ['nullable', 'string', 'max:50', Rule::unique('members', 'student_number')->ignore($member->id)],
            'class' => ['nullable', 'string', 'max:50'],
            'group_id' => ['required', 'exists:groups,id'],
            'membership_status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        try {
            DB::beginTransaction();

            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $member->user->update($userData);

            $member->update([
                'group_id' => $validated['group_id'],
                'student_number' => $validated['student_number'] ?? null,
                'class' => $validated['class'] ?? null,
                'membership_status' => $validated['membership_status'],
            ]);

            DB::commit();

            return redirect()->route('admin.members.index')
                ->with('success', 'Data anggota berhasil diperbarui.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data anggota. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(Member $member): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $user = $member->user;
            $member->delete();
            if ($user) {
                $user->delete();
            }
            DB::commit();

            return redirect()->route('admin.members.index')
                ->with('success', 'Data anggota berhasil dihapus.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menghapus data anggota.');
        }
    }
}
