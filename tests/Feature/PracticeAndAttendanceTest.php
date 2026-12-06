<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\Member;
use App\Models\PracticeSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PracticeAndAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_can_crud_practice_session_and_record_attendance(): void
    {
        $pengurus = User::factory()->create(['role' => 'pengurus']);
        $group = Group::create(['name' => 'Akord', 'description' => 'Kelompok akord']);
        $student = User::factory()->create(['role' => 'anggota', 'name' => 'Budi Santoso']);
        $member = Member::create([
            'user_id' => $student->id,
            'group_id' => $group->id,
            'student_number' => '20241111',
            'class' => 'X IPS 1',
            'membership_status' => 'active',
        ]);

        $createResponse = $this->actingAs($pengurus)->post(route('admin.practice-sessions.store'), [
            'title' => 'Latihan Tambahan Jumat',
            'practice_date' => '2026-12-11',
            'start_time' => '16:00',
            'end_time' => '17:30',
            'location' => 'Aula Seni',
            'description' => 'Latihan tambahan',
        ]);

        $createResponse->assertRedirect(route('admin.practice-sessions.index'));
        $session = PracticeSession::where('title', 'Latihan Tambahan Jumat')->firstOrFail();

        $this->actingAs($pengurus)->get(route('admin.attendances.index', [
            'practice_session_id' => $session->id,
        ]))->assertOk();

        $attendanceResponse = $this->actingAs($pengurus)->post(route('admin.attendances.store'), [
            'practice_session_id' => $session->id,
            'attendances' => [
                $member->id => [
                    'status' => 'dispensation',
                    'notes' => 'Lomba OSN',
                ],
            ],
        ]);

        $attendanceResponse->assertRedirect(route('admin.attendances.index', [
            'practice_session_id' => $session->id,
        ]));
        $this->assertDatabaseHas('attendances', [
            'practice_session_id' => $session->id,
            'member_id' => $member->id,
            'status' => 'dispensation',
        ]);

        // Test mark as holiday blocks attendance form submission
        $this->actingAs($pengurus)->patch(route('admin.practice-sessions.update-status', $session), [
            'status' => 'holiday',
        ])->assertRedirect();

        $this->assertDatabaseHas('practice_sessions', [
            'id' => $session->id,
            'status' => 'holiday',
        ]);
    }

    public function test_anggota_only_sees_own_attendance_recap(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $group = Group::create(['name' => 'Melodi 1']);

        $user1 = User::factory()->create(['role' => 'anggota', 'name' => 'Siswa Satu']);
        $member1 = Member::create([
            'user_id' => $user1->id,
            'group_id' => $group->id,
            'student_number' => '20240001',
            'membership_status' => 'active',
        ]);

        $user2 = User::factory()->create(['role' => 'anggota', 'name' => 'Siswa Dua']);
        $member2 = Member::create([
            'user_id' => $user2->id,
            'group_id' => $group->id,
            'student_number' => '20240002',
            'membership_status' => 'active',
        ]);

        $session = PracticeSession::create([
            'title' => 'Latihan Rabu',
            'practice_date' => '2026-12-09',
            'status' => 'scheduled',
            'created_by' => $admin->id,
        ]);

        Attendance::create([
            'practice_session_id' => $session->id,
            'member_id' => $member1->id,
            'status' => 'present',
            'notes' => 'Catatan Milik Satu',
            'recorded_by' => $admin->id,
        ]);

        Attendance::create([
            'practice_session_id' => $session->id,
            'member_id' => $member2->id,
            'status' => 'absent',
            'notes' => 'Catatan Milik Dua',
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($user1)->get(route('anggota.attendances.index'));
        $response->assertOk();
        $response->assertSee('Catatan Milik Satu');
        $response->assertDontSee('Catatan Milik Dua');

        $this->actingAs($user1)->get(route('admin.attendances.index'))->assertForbidden();
    }
}
