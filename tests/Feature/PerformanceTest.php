<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Member;
use App\Models\Performance;
use App\Models\PerformanceMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_performance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.performances.create'))
            ->assertOk()
            ->assertSee('Detail Kegiatan Pertunjukan');

        $response = $this->actingAs($admin)->post(route('admin.performances.store'), [
            'title' => 'Festival Angklung Sekolah',
            'event_date' => '2026-12-20',
            'location' => 'Gedung Kesenian',
            'description' => 'Penampilan tim angklung sekolah.',
            'result_name' => 'Juara 2',
            'result_description' => 'Tim memperoleh apresiasi atas kekompakan.',
        ]);
        $performance = Performance::query()->firstOrFail();

        $response->assertRedirect(route('admin.performances.show', $performance));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('performances', [
            'id' => $performance->id,
            'created_by' => $admin->id,
            'title' => 'Festival Angklung Sekolah',
            'result_name' => 'Juara 2',
        ]);
        $member = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00007');
        PerformanceMember::create([
            'performance_id' => $performance->id,
            'member_id' => $member->id,
        ]);
        $this->get(route('admin.performances.show', $performance))
            ->assertOk()
            ->assertSee('Hasil dan Pencapaian Tim');
        $this->get(route('admin.performances.edit', $performance))
            ->assertOk()
            ->assertSee('Simpan Perubahan');

        $this->put(route('admin.performances.update', $performance), [
            'title' => 'Festival Angklung Kota',
            'event_date' => '2026-12-21',
            'location' => 'Aula Sekolah',
            'description' => 'Penampilan diperbarui.',
            'result_name' => 'Finalis',
            'result_description' => 'Pencapaian tim diperbarui.',
        ])
            ->assertRedirect(route('admin.performances.show', $performance))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('performances', [
            'id' => $performance->id,
            'title' => 'Festival Angklung Kota',
            'result_description' => 'Pencapaian tim diperbarui.',
        ]);

        $this->delete(route('admin.performances.destroy', $performance))
            ->assertRedirect(route('admin.performances.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('performances', ['id' => $performance->id]);
        $this->assertDatabaseCount('performance_members', 0);
    }

    public function test_pembina_can_create_a_performance(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);

        $this->actingAs($pembina)
            ->post(route('admin.performances.store'), [
                'title' => 'Pentas Seni Sekolah',
                'event_date' => '2026-12-20',
                'location' => 'Lapangan Sekolah',
            ])
            ->assertRedirect(route('admin.performances.show', Performance::query()->firstOrFail()))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('performances', [
            'title' => 'Pentas Seni Sekolah',
            'created_by' => $pembina->id,
        ]);
    }

    public function test_pengurus_can_add_but_cannot_remove_participants_or_manage_the_performance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pengurus = User::factory()->create(['role' => 'pengurus']);
        $firstMember = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00001');
        $secondMember = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00002');
        $performance = $this->createPerformance($admin);

        $this->actingAs($pengurus)
            ->get(route('admin.performances.index'))
            ->assertOk()
            ->assertSee($performance->title);
        $this->get(route('admin.performances.show', $performance))
            ->assertOk()
            ->assertSee('Tambah Anggota')
            ->assertSee('Tambah Peserta')
            ->assertDontSee('Hapus')
            ->assertDontSee('Simpan')
            ->assertDontSee('Ubah peserta');

        $this->post(route('admin.performances.participants.store', $performance), [
            'member_id' => $firstMember->id,
        ])
            ->assertRedirect(route('admin.performances.show', $performance))
            ->assertSessionHas('success');

        $participant = PerformanceMember::query()
            ->where('performance_id', $performance->id)
            ->where('member_id', $firstMember->id)
            ->firstOrFail();

        $this->delete(route('admin.performances.participants.destroy', [$performance, $participant]))
            ->assertForbidden();

        $this->assertDatabaseHas('performance_members', ['id' => $participant->id]);

        $this->post(route('admin.performances.store'), [])
            ->assertForbidden();
        $this->put(route('admin.performances.update', $performance), [])
            ->assertForbidden();
        $this->delete(route('admin.performances.destroy', $performance))
            ->assertForbidden();
    }

    public function test_admin_and_pembina_can_remove_only_participants_of_their_performance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pembina = User::factory()->create(['role' => 'pembina']);
        $adminMember = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00008');
        $pembinaMember = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00009');
        $foreignMember = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00010');
        $adminPerformance = $this->createPerformance($admin, ['title' => 'Pentas Admin']);
        $pembinaPerformance = $this->createPerformance($admin, ['title' => 'Pentas Pembina']);
        $foreignPerformance = $this->createPerformance($admin, ['title' => 'Pentas Lain']);
        $adminParticipant = PerformanceMember::create([
            'performance_id' => $adminPerformance->id,
            'member_id' => $adminMember->id,
        ]);
        $pembinaParticipant = PerformanceMember::create([
            'performance_id' => $pembinaPerformance->id,
            'member_id' => $pembinaMember->id,
        ]);
        $foreignParticipant = PerformanceMember::create([
            'performance_id' => $foreignPerformance->id,
            'member_id' => $foreignMember->id,
        ]);

        foreach ([
            [$admin, $adminPerformance, $adminParticipant],
            [$pembina, $pembinaPerformance, $pembinaParticipant],
        ] as [$user, $performance, $participant]) {
            $this->actingAs($user)
                ->get(route('admin.performances.show', $performance))
                ->assertOk()
                ->assertSee('Tambah Anggota')
                ->assertSee('Tambah Peserta')
                ->assertSee('Hapus')
                ->assertDontSee('Simpan')
                ->assertDontSee('Ubah peserta');

            $this->delete(route('admin.performances.participants.destroy', [$performance, $participant]))
                ->assertRedirect(route('admin.performances.show', $performance))
                ->assertSessionHas('success');

            $this->assertDatabaseMissing('performance_members', ['id' => $participant->id]);
            $this->assertDatabaseHas('performances', ['id' => $performance->id]);
        }

        $this->actingAs($admin)
            ->delete(route('admin.performances.participants.destroy', [$adminPerformance, $foreignParticipant]))
            ->assertNotFound();

        $this->assertDatabaseHas('performance_members', ['id' => $foreignParticipant->id]);
    }

    public function test_duplicate_participants_are_rejected_without_creating_another_relation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = $this->createMember(User::factory()->create(['role' => 'anggota']), 'S00004');
        $performance = $this->createPerformance($admin);
        PerformanceMember::create([
            'performance_id' => $performance->id,
            'member_id' => $member->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.performances.show', $performance))
            ->post(route('admin.performances.participants.store', $performance), [
                'member_id' => $member->id,
            ])
            ->assertRedirect(route('admin.performances.show', $performance))
            ->assertSessionHasErrors('member_id');

        $this->assertDatabaseCount('performance_members', 1);
    }

    public function test_member_can_view_events_and_filter_to_only_their_own_participation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $memberUser = User::factory()->create(['role' => 'anggota']);
        $otherMemberUser = User::factory()->create(['role' => 'anggota']);
        $member = $this->createMember($memberUser, 'S00005');
        $otherMember = $this->createMember($otherMemberUser, 'S00006');
        $ownPerformance = $this->createPerformance($admin, ['title' => 'Pentas yang Diikuti']);
        $otherPerformance = $this->createPerformance($admin, ['title' => 'Pentas Anggota Lain']);
        PerformanceMember::create([
            'performance_id' => $ownPerformance->id,
            'member_id' => $member->id,
        ]);
        PerformanceMember::create([
            'performance_id' => $ownPerformance->id,
            'member_id' => $otherMember->id,
        ]);
        PerformanceMember::create([
            'performance_id' => $otherPerformance->id,
            'member_id' => $otherMember->id,
        ]);

        $this->actingAs($memberUser)
            ->get(route('anggota.performances.index', ['filter' => 'participating']))
            ->assertOk()
            ->assertSee('Pentas yang Diikuti')
            ->assertDontSee('Pentas Anggota Lain');

        $this->get(route('anggota.performances.show', $ownPerformance))
            ->assertOk()
            ->assertSee('Informasi Keikutsertaan Anda')
            ->assertSee('Pentas yang Diikuti')
            ->assertSee($memberUser->name)
            ->assertSee($otherMemberUser->name);

        $this->post(route('admin.performances.participants.store', $ownPerformance), [
            'member_id' => $otherMember->id,
        ])->assertForbidden();

        $this->post(route('admin.performances.store'), [])
            ->assertForbidden();
        $this->get(route('admin.performances.index'))
            ->assertForbidden();
    }

    public function test_performance_requires_a_title_and_valid_event_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.performances.create'))
            ->post(route('admin.performances.store'), [
                'title' => '',
                'event_date' => 'not-a-date',
            ])
            ->assertRedirect(route('admin.performances.create'))
            ->assertSessionHasErrors(['title', 'event_date']);

        $this->assertDatabaseCount('performances', 0);
    }

    private function createMember(User $user, string $studentNumber): Member
    {
        $group = Group::create(['name' => 'Kelompok '.$user->id]);

        return Member::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'student_number' => $studentNumber,
            'class' => 'XI-IPA 1',
            'membership_status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createPerformance(User $creator, array $attributes = []): Performance
    {
        return Performance::create(array_merge([
            'title' => 'Pentas Seni Angklung',
            'event_date' => '2026-12-20',
            'location' => 'Aula Sekolah',
            'description' => 'Penampilan tim angklung sekolah.',
            'created_by' => $creator->id,
        ], $attributes));
    }
}
