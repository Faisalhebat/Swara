<?php

namespace App\Http\Controllers\Admin;

use App\Exports\WeeklyAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\PracticeSession;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends Controller
{
    /**
     * Display the attendance recording & recap page for a selected practice session.
     */
    public function index(Request $request): View
    {
        $wednesdayDate = now()->isWednesday()
            ? now()->toDateString()
            : now()->next(Carbon::WEDNESDAY)->toDateString();

        $defaultWednesdaySession = PracticeSession::firstOrCreate(
            ['practice_date' => $wednesdayDate],
            [
                'title' => 'Latihan Rutin Hari Rabu',
                'start_time' => '16:00',
                'end_time' => '17:30',
                'location' => 'Aula Seni Sekolah',
                'description' => 'Jadwal latihan rutin mingguan setiap hari Rabu.',
                'status' => 'scheduled',
                'created_by' => Auth::id(),
            ]
        );

        $sessions = PracticeSession::orderBy('practice_date', 'desc')->get();
        $selectedSessionId = $request->integer('practice_session_id') ?: $defaultWednesdaySession->id;
        $selectedSession = $sessions->firstWhere('id', $selectedSessionId) ?? $defaultWednesdaySession;

        $members = Member::with(['user', 'group'])
            ->where('membership_status', 'active')
            ->orderBy('id')
            ->get();

        $existingAttendances = $selectedSession
            ? Attendance::where('practice_session_id', $selectedSession->id)->get()->keyBy('member_id')
            : collect();

        return view('admin.attendances.index', compact(
            'sessions',
            'selectedSession',
            'members',
            'existingAttendances'
        ));
    }

    /**
     * Store or update bulk attendances for a practice session.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'practice_session_id' => ['required', 'exists:practice_sessions,id'],
            'attendances' => ['required', 'array'],
            'attendances.*.status' => ['required', Rule::in(['present', 'sick', 'permitted', 'dispensation', 'absent'])],
            'attendances.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        $session = PracticeSession::findOrFail($validated['practice_session_id']);
        if ($session->status !== 'scheduled') {
            return redirect()->route('admin.attendances.index', [
                'practice_session_id' => $session->id,
            ])->with('error', 'Sesi latihan berstatus Libur atau Tidak Ada Kegiatan, absensi tidak perlu diisi.');
        }

        try {
            DB::beginTransaction();

            foreach ($validated['attendances'] as $memberId => $data) {
                if (! Member::where('id', $memberId)->exists()) {
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'practice_session_id' => $validated['practice_session_id'],
                        'member_id' => $memberId,
                    ],
                    [
                        'status' => $data['status'],
                        'notes' => $data['notes'] ?? null,
                        'recorded_by' => Auth::id(),
                    ]
                );
            }

            DB::commit();

            return redirect()->route('admin.attendances.index', [
                'practice_session_id' => $validated['practice_session_id'],
            ])->with('success', 'Data absensi latihan berhasil disimpan.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menyimpan absensi latihan. Silakan coba lagi.');
        }
    }

    /**
     * Export weekly attendance recap to Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        [$sessions, $members, $attendancesBySessionAndMember, $weekStart, $weekEnd] = $this->getWeeklyExportData($request);

        $filename = 'absensi-mingguan-'.$weekStart->format('Y-m-d').'-sd-'.$weekEnd->format('Y-m-d').'.xlsx';

        return Excel::download(
            new WeeklyAttendanceExport($sessions, $members, $attendancesBySessionAndMember, $weekStart, $weekEnd),
            $filename
        );
    }

    /**
     * Export weekly attendance recap to PDF (.pdf).
     */
    public function exportPdf(Request $request): Response
    {
        [$sessions, $members, $attendancesBySessionAndMember, $weekStart, $weekEnd] = $this->getWeeklyExportData($request);

        $filename = 'absensi-mingguan-'.$weekStart->format('Y-m-d').'-sd-'.$weekEnd->format('Y-m-d').'.pdf';

        return Pdf::loadView('admin.attendances.pdf', compact(
            'sessions',
            'members',
            'attendancesBySessionAndMember',
            'weekStart',
            'weekEnd'
        ))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    /**
     * Collect weekly sessions, active members, and attendance records for export.
     *
     * @return array{0: Collection, 1: Collection, 2: Collection, 3: Carbon, 4: Carbon}
     */
    private function getWeeklyExportData(Request $request): array
    {
        $selectedSession = $request->integer('practice_session_id')
            ? PracticeSession::find($request->integer('practice_session_id'))
            : PracticeSession::orderBy('practice_date', 'desc')->first();

        $referenceDate = $selectedSession?->practice_date
            ? $selectedSession->practice_date->copy()
            : now();

        $weekStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $referenceDate->copy()->endOfWeek(Carbon::SUNDAY);

        $sessions = PracticeSession::whereBetween('practice_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->orderBy('practice_date')
            ->get();

        $members = Member::with(['user', 'group'])
            ->where('membership_status', 'active')
            ->orderBy('id')
            ->get();

        $attendancesBySessionAndMember = Attendance::whereIn('practice_session_id', $sessions->pluck('id'))
            ->get()
            ->keyBy(fn (Attendance $attendance) => $attendance->practice_session_id.'_'.$attendance->member_id);

        return [$sessions, $members, $attendancesBySessionAndMember, $weekStart, $weekEnd];
    }
}
