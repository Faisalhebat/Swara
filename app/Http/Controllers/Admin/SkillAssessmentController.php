<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Member;
use App\Models\SkillAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SkillAssessmentController extends Controller
{
    public function index(Request $request): View
    {
        $filterValidator = Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:100'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'assessment_date' => ['nullable', 'date'],
        ], [
            'group_id.exists' => 'Kelompok yang dipilih tidak ditemukan.',
            'assessment_date.date' => 'Tanggal filter tidak valid.',
        ]);
        $validatedFilters = $filterValidator->passes() ? $filterValidator->validated() : [];
        $search = trim($validatedFilters['search'] ?? '');
        $groupId = (int) ($validatedFilters['group_id'] ?? 0);
        $assessmentDate = $validatedFilters['assessment_date'] ?? '';
        $filterErrors = $filterValidator->errors();

        $assessments = SkillAssessment::with(['member.user', 'member.group', 'assessor'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery
                        ->whereHas('member.user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('member', fn ($memberQuery) => $memberQuery->where('student_number', 'like', "%{$search}%"));
                });
            })
            ->when($groupId > 0, fn ($query) => $query->whereHas('member', fn ($memberQuery) => $memberQuery->where('group_id', $groupId)))
            ->when($assessmentDate !== '', fn ($query) => $query->whereDate('assessment_date', $assessmentDate))
            ->latest('assessment_date')
            ->paginate(10)
            ->withQueryString();

        $groups = Group::orderBy('name')->get();

        return view('admin.skill-assessments.index', compact('assessments', 'groups', 'search', 'groupId', 'assessmentDate', 'filterErrors'));
    }

    public function create(): View
    {
        $members = Member::with(['user', 'group'])->orderBy('id')->get();

        return view('admin.skill-assessments.create', compact('members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $this->validateAssessmentData($request);
        $validatedData['overall_score'] = round(($validatedData['note_accuracy'] + $validatedData['tempo'] + $validatedData['teamwork']) / 3, 2);
        $validatedData['assessed_by'] = Auth::id();
        $assessment = SkillAssessment::create($validatedData);

        return redirect()->route('admin.skill-assessments.show', $assessment)
            ->with('success', 'Evaluasi kemampuan berhasil ditambahkan.');
    }

    public function show(SkillAssessment $skillAssessment): View
    {
        $skillAssessment->load('member.user', 'member.group');
        $member = $skillAssessment->member;
        $assessments = SkillAssessment::with('assessor')
            ->where('member_id', $member->id)
            ->latest('assessment_date')
            ->paginate(10);

        return view('admin.skill-assessments.show', compact('member', 'assessments'));
    }

    public function edit(SkillAssessment $skillAssessment): View
    {
        $members = Member::with(['user', 'group'])->orderBy('id')->get();

        return view('admin.skill-assessments.edit', compact('skillAssessment', 'members'));
    }

    public function update(Request $request, SkillAssessment $skillAssessment): RedirectResponse
    {
        $validatedData = $this->validateAssessmentData($request);
        $validatedData['overall_score'] = round(($validatedData['note_accuracy'] + $validatedData['tempo'] + $validatedData['teamwork']) / 3, 2);
        $skillAssessment->update($validatedData);

        return redirect()->route('admin.skill-assessments.show', $skillAssessment)
            ->with('success', 'Evaluasi kemampuan berhasil diperbarui.');
    }

    private function validateAssessmentData(Request $request): array
    {
        return $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'assessment_date' => ['required', 'date'],
            'note_accuracy' => ['nullable', 'integer', 'between:1,5'],
            'tempo' => ['nullable', 'integer', 'between:1,5'],
            'teamwork' => ['nullable', 'integer', 'between:1,5'],
            'overall_score' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,5'],
            'evaluation_notes' => ['nullable', 'string'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'assessment_date.required' => 'Tanggal evaluasi wajib diisi.',
            'assessment_date.date' => 'Tanggal evaluasi tidak valid.',
            'note_accuracy.integer' => 'Ketepatan Nada harus berupa angka bulat.',
            'note_accuracy.between' => 'Ketepatan Nada harus bernilai 1 sampai 5.',
            'tempo.integer' => 'Tempo harus berupa angka bulat.',
            'tempo.between' => 'Tempo harus bernilai 1 sampai 5.',
            'teamwork.integer' => 'Kerja Sama harus berupa angka bulat.',
            'teamwork.between' => 'Kerja Sama harus bernilai 1 sampai 5.',
            'overall_score.numeric' => 'Skor gabungan harus berupa angka.',
            'overall_score.decimal' => 'Skor gabungan maksimal memiliki dua angka di belakang koma.',
            'overall_score.between' => 'Skor gabungan harus bernilai 0 sampai 5.',
        ]);
    }
}
