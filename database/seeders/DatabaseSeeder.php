<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Group;
use App\Models\Member;
use App\Models\Performance;
use App\Models\PerformanceMember;
use App\Models\SkillAssessment;
use App\Models\Song;
use App\Models\SongMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password123');

        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Swara',
                'password' => $password,
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pengurus@gmail.com'],
            [
                'name' => 'Raka Pratama',
                'password' => $password,
                'role' => 'pengurus',
            ]
        );

        $anggota = User::updateOrCreate(
            ['email' => 'anggota@gmail.com'],
            [
                'name' => 'Nadia Kusuma',
                'password' => $password,
                'role' => 'anggota',
            ]
        );

        $groups = collect(['Kelompok 1', 'Kelompok 2', 'Kelompok 3'])->map(function (string $name) {
            return Group::firstOrCreate(
                ['name' => $name],
                ['description' => $name . ' latihan angklung.']
            );
        });

        $classes = ['PPLG', 'DKV', 'TKJ', 'PMN', 'HTL', 'KLN', 'MPLB'];

        Member::updateOrCreate(
            ['user_id' => $anggota->id],
            [
                'group_id' => $groups->first()->id,
                'student_number' => '20241008',
                'class' => 'PPLG',
                'membership_status' => 'active',
            ]
        );

        // Dummy Evaluasi Kemampuan (skala 1-5)
        $sampleMembers = Member::where('membership_status', 'active')->take(10)->get();
        foreach ($sampleMembers as $idx => $sampleMember) {
            $noteAccuracy = 3 + ($idx % 3);
            $tempo = 3 + (($idx + 1) % 3);
            $teamwork = 4 + ($idx % 2);

            SkillAssessment::updateOrCreate(
                [
                    'member_id' => $sampleMember->id,
                    'assessment_date' => now()->subDays($idx + 1)->toDateString(),
                ],
                [
                    'assessed_by' => $admin->id,
                    'note_accuracy' => $noteAccuracy,
                    'tempo' => $tempo,
                    'teamwork' => $teamwork,
                    'overall_score' => round(($noteAccuracy + $tempo + $teamwork) / 3, 2),
                    'evaluation_notes' => 'Penguasaan nada cukup baik; pertahankan kekompakan saat perpindahan birama.',
                ]
            );
        }
    }
}
