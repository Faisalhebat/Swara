<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\SkillAssessment;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SkillAssessmentController extends Controller
{
    public function index(): View
    {
        $member = Member::with('group')
            ->where('user_id', Auth::id())
            ->first();

        $assessments = SkillAssessment::with('assessor')
            ->whereHas('member', fn ($query) => $query->where('user_id', Auth::id()))
            ->latest('assessment_date')
            ->paginate(10);

        return view('anggota.skill-assessments.index', compact('member', 'assessments'));
    }
}
