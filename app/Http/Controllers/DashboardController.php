<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\Member;
use App\Models\Performance;
use App\Models\PracticeSession;
use App\Models\SkillAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard according to the authenticated user's role.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        if ($user->role === 'anggota') {
            $member = Member::with('group')->where('user_id', $user->id)->first();

            $attendanceCounts = [
                'present' => 0,
                'sick' => 0,
                'permitted' => 0,
                'absent' => 0,
            ];
            $latestAttendance = null;
            $latestAssessment = null;

            if ($member) {
                $attendances = Attendance::with('practiceSession')
                    ->where('member_id', $member->id)
                    ->latest()
                    ->get();

                $attendanceCounts = [
                    'present' => $attendances->where('status', 'present')->count(),
                    'sick' => $attendances->where('status', 'sick')->count(),
                    'permitted' => $attendances->where('status', 'permitted')->count(),
                    'absent' => $attendances->where('status', 'absent')->count(),
                ];

                $latestAttendance = $attendances->first();

                $latestAssessment = SkillAssessment::with('assessor')
                    ->where('member_id', $member->id)
                    ->latest('assessment_date')
                    ->first();
            }

            $nextPractice = PracticeSession::whereDate('practice_date', '>=', now()->toDateString())
                ->orderBy('practice_date')
                ->first();

            $nextPerformance = Performance::whereDate('event_date', '>=', now()->toDateString())
                ->orderBy('event_date')
                ->first();

            return view('anggota.dashboard.index', compact(
                'user',
                'member',
                'attendanceCounts',
                'latestAttendance',
                'latestAssessment',
                'nextPractice',
                'nextPerformance'
            ));
        }

        // Dashboard Pengelola (admin, pengurus)
        $activeMembersCount = Member::where('membership_status', 'active')->count();
        $totalMembersCount = Member::count();
        $groupsCount = Group::count();
        $monthlySessionsCount = PracticeSession::whereMonth('practice_date', now()->month)
            ->whereYear('practice_date', now()->year)
            ->count();
        $nextPractice = PracticeSession::whereDate('practice_date', '>=', now()->toDateString())
            ->orderBy('practice_date')
            ->first();
        $nextPerformance = Performance::whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->first();

        $upcomingSessions = PracticeSession::withCount([
            'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
        ])
            ->orderBy('practice_date', 'desc')
            ->take(5)
            ->get();

        $latestSession = PracticeSession::latest('practice_date')->first();
        $latestAttendanceStats = [
            'present' => 0,
            'permitted' => 0,
            'sick' => 0,
            'absent' => 0,
        ];

        if ($latestSession) {
            $sessionAttendances = Attendance::where('practice_session_id', $latestSession->id)->get();
            $latestAttendanceStats = [
                'present' => $sessionAttendances->where('status', 'present')->count(),
                'permitted' => $sessionAttendances->where('status', 'permitted')->count(),
                'sick' => $sessionAttendances->where('status', 'sick')->count(),
                'absent' => $sessionAttendances->where('status', 'absent')->count(),
            ];
        }

        return view('admin.dashboard.index', compact(
            'user',
            'activeMembersCount',
            'totalMembersCount',
            'groupsCount',
            'monthlySessionsCount',
            'nextPractice',
            'nextPerformance',
            'upcomingSessions',
            'latestAttendanceStats'
        ));
    }
}
