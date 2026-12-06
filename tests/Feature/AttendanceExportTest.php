<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\Member;
use App\Models\PracticeSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_weekly_attendance_to_excel_and_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $group = Group::create(['name' => 'Melodi 1', 'description' => 'Kelompok melodi']);
        $student = User::factory()->create(['role' => 'anggota', 'name' => 'Nadia Kusuma']);
        $member = Member::create([
            'user_id' => $student->id,
            'group_id' => $group->id,
            'student_number' => '20241008',
            'class' => 'X IPA 1',
            'membership_status' => 'active',
        ]);

        $session = PracticeSession::create([
            'title' => 'Latihan Rutin Hari Rabu',
            'practice_date' => now()->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'Aula Seni Sekolah',
            'status' => 'scheduled',
            'created_by' => $admin->id,
        ]);

        Attendance::create([
            'practice_session_id' => $session->id,
            'member_id' => $member->id,
            'status' => 'present',
            'notes' => 'Tepat waktu',
            'recorded_by' => $admin->id,
        ]);

        $excelResponse = $this->actingAs($admin)->get(route('admin.attendances.export-excel', [
            'practice_session_id' => $session->id,
        ]));
        $excelResponse->assertOk();
        $excelResponse->assertHeader('content-disposition');

        $pdfResponse = $this->actingAs($admin)->get(route('admin.attendances.export-pdf', [
            'practice_session_id' => $session->id,
        ]));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_anggota_cannot_access_attendance_exports(): void
    {
        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($anggota)->get(route('admin.attendances.export-excel'))->assertForbidden();
        $this->actingAs($anggota)->get(route('admin.attendances.export-pdf'))->assertForbidden();
    }
}
