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

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Swara',
                'password' => $password,
                'role' => 'admin',
            ]
        );

        $pembina = User::updateOrCreate(
            ['email' => 'pembina@gmail.com'],
            [
                'name' => 'Bapak Ardiansyah',
                'password' => $password,
                'role' => 'pembina',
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

        // Generate 25 dummy anggota secara otomatis
        for ($i = 1; $i <= 25; $i++) {
            $dummyUser = User::updateOrCreate(
                ['email' => "anggota{$i}@gmail.com"],
                [
                    'name' => fake()->name(),
                    'password' => $password,
                    'role' => 'anggota',
                ]
            );

            Member::updateOrCreate(
                ['user_id' => $dummyUser->id],
                [
                    'group_id' => $groups[($i - 1) % $groups->count()]->id,
                    'student_number' => (string) (20242000 + $i),
                    'class' => $classes[($i - 1) % count($classes)],
                    'membership_status' => $i % 7 === 0 ? 'inactive' : 'active',
                ]
            );
        }

        // 1. Dummy Perpustakaan Lagu & Materi
        $songsData = [
            ['title' => 'Manuk Dadali', 'origin' => 'Jawa Barat', 'difficulty' => 'Menengah', 'description' => 'Aransemen empat suara dengan tempo moderato untuk pertunjukan sekolah.'],
            ['title' => 'Es Lilin', 'origin' => 'Jawa Barat', 'difficulty' => 'Pemula', 'description' => 'Lagu daerah Sunda yang cocok untuk latihan dasar kekompakan nada.'],
            ['title' => 'Indonesia Pusaka', 'origin' => 'Nasional', 'difficulty' => 'Lanjutan', 'description' => 'Repertoar wajib untuk upacara dan acara formal sekolah.'],
            ['title' => 'Bubuy Bulan', 'origin' => 'Jawa Barat', 'difficulty' => 'Pemula', 'description' => 'Latihan penguasaan dinamika lembut dan tempo stabil.'],
            ['title' => 'Ampar-Ampar Pisang', 'origin' => 'Kalimantan Selatan', 'difficulty' => 'Menengah', 'description' => 'Lagu dengan ritme ceria untuk latihan transisi cepat.'],
        ];

        foreach ($songsData as $songData) {
            $song = Song::firstOrCreate(
                ['title' => $songData['title']],
                array_merge($songData, ['created_by' => $pembina->id])
            );

            SongMaterial::firstOrCreate(
                ['song_id' => $song->id, 'title' => 'Panduan Video ' . $song->title],
                [
                    'material_type' => 'video',
                    'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'description' => 'Video panduan tempo dan aba-aba dirigen.',
                ]
            );
        }

        // 2. Dummy Evaluasi Kemampuan (skala 1-5)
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
                    'assessed_by' => $pembina->id,
                    'note_accuracy' => $noteAccuracy,
                    'tempo' => $tempo,
                    'teamwork' => $teamwork,
                    'overall_score' => round(($noteAccuracy + $tempo + $teamwork) / 3, 2),
                    'evaluation_notes' => 'Penguasaan nada cukup baik; pertahankan kekompakan saat perpindahan birama.',
                ]
            );
        }

        // 3. Dummy Pertunjukan & Peserta
        $performancesData = [
            [
                'title' => 'Pentas Seni Sekolah 2026',
                'event_date' => now()->addDays(14)->toDateString(),
                'location' => 'Lapangan Utama Sekolah',
                'description' => 'Penampilan utama tim angklung pada acara Pentas Seni tahunan.',
                'result_name' => null,
                'result_description' => null,
            ],
            [
                'title' => 'Festival Angklung Pelajar Kota',
                'event_date' => now()->subDays(20)->toDateString(),
                'location' => 'Gedung Kesenian Daerah',
                'description' => 'Kompetisi ansambel angklung tingkat SMA/SMK.',
                'result_name' => 'Juara 2 Ansambel Terbaik',
                'result_description' => 'Meraih peringkat kedua dengan nilai kekompakan tertinggi.',
            ],
            [
                'title' => 'Upacara Hari Pendidikan Nasional',
                'event_date' => now()->addDays(30)->toDateString(),
                'location' => 'Halaman Upacara',
                'description' => 'Pengiring lagu wajib nasional.',
                'result_name' => null,
                'result_description' => null,
            ],
        ];

        foreach ($performancesData as $perfData) {
            $performance = Performance::firstOrCreate(
                ['title' => $perfData['title']],
                array_merge($perfData, ['created_by' => $pembina->id])
            );

            foreach ($sampleMembers->take(6) as $participant) {
                PerformanceMember::firstOrCreate([
                    'performance_id' => $performance->id,
                    'member_id' => $participant->id,
                ]);
            }

            // 4. Dummy Galeri Dokumentasi
            Gallery::firstOrCreate(
                ['title' => 'Dokumentasi ' . $performance->title],
                [
                    'description' => 'Foto kegiatan dan persiapan ' . $performance->title . '.',
                    'file_path' => 'galleries/sample.jpg',
                    'uploaded_by' => $pembina->id,
                    'performance_id' => $performance->id,
                ]
            );
        }
    }
}
