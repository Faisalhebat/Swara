<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Display the authenticated member's own attendance recap.
     */
    public function index(): View
    {
        $member = Member::where('user_id', Auth::id())->first();

        $attendances = $member
            ? Attendance::with('practiceSession')
                ->where('member_id', $member->id)
                ->latest()
                ->paginate(10)
            : collect();

        $allAttendances = $member
            ? Attendance::where('member_id', $member->id)->get()
            : collect();

        $counts = [
            'present' => $allAttendances->where('status', 'present')->count(),
            'sick' => $allAttendances->where('status', 'sick')->count(),
            'permitted' => $allAttendances->where('status', 'permitted')->count(),
            'absent' => $allAttendances->where('status', 'absent')->count(),
        ];

        return view('anggota.attendances.index', compact('member', 'attendances', 'counts'));
    }
}
