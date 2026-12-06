<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pembina_and_pengurus_can_manage_members(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $group = Group::create(['name' => 'Melodi 1', 'description' => 'Kelompok melodi']);

        $this->actingAs($admin)->get(route('admin.members.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.members.create'))->assertOk();

        $storeResponse = $this->actingAs($admin)->post(route('admin.members.store'), [
            'name' => 'Siti Rahma',
            'email' => 'siti@swara.sch.id',
            'password' => 'password123',
            'role' => 'anggota',
            'student_number' => '20249999',
            'class' => 'XI IPA 2',
            'group_id' => $group->id,
            'membership_status' => 'active',
        ]);

        $storeResponse->assertRedirect(route('admin.members.index'));
        $storeResponse->assertSessionHas('success');

        $member = Member::where('student_number', '20249999')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.members.show', $member))->assertOk();
        $this->actingAs($admin)->get(route('admin.members.edit', $member))->assertOk();

        $updateResponse = $this->actingAs($admin)->put(route('admin.members.update', $member), [
            'name' => 'Siti Rahma Updated',
            'email' => 'siti@swara.sch.id',
            'role' => 'pengurus',
            'student_number' => '20249999',
            'class' => 'XI IPA 2',
            'group_id' => $group->id,
            'membership_status' => 'inactive',
        ]);

        $updateResponse->assertRedirect(route('admin.members.index'));
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'membership_status' => 'inactive',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $member->user_id,
            'role' => 'pengurus',
        ]);
    }

    public function test_anggota_cannot_access_member_management(): void
    {
        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($anggota)->get(route('admin.members.index'))->assertForbidden();
        $this->actingAs($anggota)->get(route('admin.members.create'))->assertForbidden();
    }
}
