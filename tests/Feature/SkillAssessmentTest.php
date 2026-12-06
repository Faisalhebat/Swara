<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Member;
use App\Models\SkillAssessment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_list_skill_assessments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $memberUser = User::factory()->create(['role' => 'anggota', 'name' => 'Nadia Kusuma']);
        $member = $this->createMember($memberUser, '20241008');

        $this->actingAs($admin)
            ->get(route('admin.skill-assessments.create'))
            ->assertOk()
            ->assertSee('Catat Evaluasi Kemampuan Anggota');

        $response = $this->actingAs($admin)->post(route('admin.skill-assessments.store'), [
            'member_id' => $member->id,
            'assessment_date' => '2026-10-10',
            'note_accuracy' => 5,
            'tempo' => 4,
            'teamwork' => 3,
            'overall_score' => 4.25,
            'evaluation_notes' => 'Ketepatan nada semakin konsisten.',
        ]);

        $assessment = SkillAssessment::query()->firstOrFail();

        $response->assertRedirect(route('admin.skill-assessments.show', $assessment));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('skill_assessments', [
            'id' => $assessment->id,
            'member_id' => $member->id,
            'assessed_by' => $admin->id,
            'note_accuracy' => 5,
            'tempo' => 4,
            'teamwork' => 3,
            'evaluation_notes' => 'Ketepatan nada semakin konsisten.',
        ]);
        $this->assertSame('2026-10-10', $assessment->fresh()->assessment_date->toDateString());
        $this->assertSame('4.25', $assessment->fresh()->overall_score);

        $this->get(route('admin.skill-assessments.index'))
            ->assertOk()
            ->assertSee('Nadia Kusuma')
            ->assertSee(route('admin.skill-assessments.index'))
            ->assertSee('5/5');
    }

    public function test_pembina_can_edit_and_view_member_assessment_history(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $memberUser = User::factory()->create(['role' => 'anggota', 'name' => 'Siti Rahmawati']);
        $member = $this->createMember($memberUser, '20241009');
        $assessment = $this->createAssessment($member, $pembina);

        $this->actingAs($pembina)
            ->get(route('admin.skill-assessments.show', $assessment))
            ->assertOk()
            ->assertSee('Siti Rahmawati')
            ->assertSee('Riwayat Tanggal Evaluasi')
            ->assertSee('4,25');

        $this->get(route('admin.skill-assessments.edit', $assessment))
            ->assertOk()
            ->assertSee('Perbarui Evaluasi Kemampuan Anggota');

        $response = $this->put(route('admin.skill-assessments.update', $assessment), [
            'member_id' => $member->id,
            'assessment_date' => '2026-11-01',
            'note_accuracy' => 3,
            'tempo' => 4,
            'teamwork' => 5,
            'overall_score' => 4.00,
            'evaluation_notes' => 'Kerja sama tim semakin baik.',
        ]);

        $response->assertRedirect(route('admin.skill-assessments.show', $assessment));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('skill_assessments', [
            'id' => $assessment->id,
            'note_accuracy' => 3,
            'tempo' => 4,
            'teamwork' => 5,
            'evaluation_notes' => 'Kerja sama tim semakin baik.',
        ]);
        $this->assertSame('2026-11-01', $assessment->fresh()->assessment_date->toDateString());
        $this->assertSame('4.00', $assessment->fresh()->overall_score);
    }

    public function test_pengurus_cannot_manage_skill_assessments(): void
    {
        $pengurus = User::factory()->create(['role' => 'pengurus']);

        $this->actingAs($pengurus)
            ->get(route('admin.skill-assessments.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.skill-assessments.index'));

        $this->post(route('admin.skill-assessments.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('skill_assessments', 0);
    }

    public function test_member_can_only_view_their_own_assessments(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $memberUser = User::factory()->create(['role' => 'anggota', 'name' => 'Anggota Sendiri']);
        $otherMemberUser = User::factory()->create(['role' => 'anggota', 'name' => 'Anggota Lain']);
        $member = $this->createMember($memberUser, '20241010');
        $otherMember = $this->createMember($otherMemberUser, '20241011');

        $this->createAssessment($member, $pembina, [
            'evaluation_notes' => 'CATATAN-MILIK-SENDIRI',
        ]);
        $this->createAssessment($otherMember, $pembina, [
            'evaluation_notes' => 'CATATAN-ANGGOTA-LAIN',
        ]);

        $this->actingAs($memberUser)
            ->get(route('anggota.skill-assessments.index'))
            ->assertOk()
            ->assertSee(route('anggota.skill-assessments.index'))
            ->assertSee('CATATAN-MILIK-SENDIRI')
            ->assertSee('4,25')
            ->assertDontSee('CATATAN-ANGGOTA-LAIN');

        $this->get(route('admin.skill-assessments.index'))->assertForbidden();
    }

    public function test_assessment_rejects_scores_outside_configured_ranges(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $memberUser = User::factory()->create(['role' => 'anggota']);
        $member = $this->createMember($memberUser, '20241012');

        $response = $this->actingAs($admin)
            ->from(route('admin.skill-assessments.create'))
            ->post(route('admin.skill-assessments.store'), [
                'member_id' => $member->id,
                'assessment_date' => '2026-10-10',
                'note_accuracy' => 6,
                'tempo' => 3,
                'teamwork' => 3,
                'overall_score' => 5.01,
            ]);

        $response->assertRedirect(route('admin.skill-assessments.create'));
        $response->assertSessionHasErrors(['note_accuracy', 'overall_score']);
        $this->assertDatabaseCount('skill_assessments', 0);
    }

    public function test_overall_score_rejects_more_than_two_decimal_places(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $memberUser = User::factory()->create(['role' => 'anggota']);
        $member = $this->createMember($memberUser, '20241013');

        $response = $this->actingAs($admin)
            ->from(route('admin.skill-assessments.create'))
            ->post(route('admin.skill-assessments.store'), [
                'member_id' => $member->id,
                'assessment_date' => '2026-10-10',
                'note_accuracy' => 4,
                'tempo' => 3,
                'teamwork' => 4,
                'overall_score' => 3.141,
            ]);

        $response->assertRedirect(route('admin.skill-assessments.create'));
        $response->assertSessionHasErrors('overall_score');
        $this->assertDatabaseCount('skill_assessments', 0);
    }

    public function test_invalid_assessment_filter_is_reported_without_redirecting(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.skill-assessments.index', ['assessment_date' => 'invalid-date']))
            ->assertOk()
            ->assertSee('Tanggal filter tidak valid.');
    }

    public function test_guests_are_redirected_from_assessment_pages(): void
    {
        $this->get(route('admin.skill-assessments.index'))
            ->assertRedirect(route('login'));

        $this->get(route('anggota.skill-assessments.index'))
            ->assertRedirect(route('login'));
    }

    private function createMember(User $user, string $studentNumber): Member
    {
        $group = Group::create(['name' => 'Melodi']);

        return Member::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'student_number' => $studentNumber,
            'class' => 'X IPA 1',
            'membership_status' => 'active',
        ]);
    }

    private function createAssessment(Member $member, User $assessor, array $attributes = []): SkillAssessment
    {
        return SkillAssessment::create(array_merge([
            'member_id' => $member->id,
            'assessed_by' => $assessor->id,
            'assessment_date' => '2026-10-10',
            'note_accuracy' => 4,
            'tempo' => 3,
            'teamwork' => 4,
            'overall_score' => 4.25,
            'evaluation_notes' => 'Catatan evaluasi awal.',
        ], $attributes));
    }
}
