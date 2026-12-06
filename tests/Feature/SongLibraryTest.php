<?php

namespace Tests\Feature;

use App\Models\Song;
use App\Models\SongMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SongLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_song_form_shows_supported_file_formats_and_video_url_input(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);

        $response = $this->actingAs($pembina)->get(route('admin.songs.create'));

        $response->assertOk();
        $response->assertSee('accept=".pdf,.png,.jpg"', false);
        $response->assertSee('URL Video');
    }

    public function test_video_material_rejects_file_uploads(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->from(route('admin.songs.create'))->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Video Lagu',
                    'material_type' => 'video',
                    'file' => UploadedFile::fake()->create('notasi.pdf', 100, 'application/pdf'),
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.create'));
        $response->assertSessionHasErrors(['materials.0.file', 'materials.0.url']);
        $this->assertDatabaseCount('songs', 0);
    }

    public function test_pdf_png_and_jpg_material_files_are_accepted(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Partitur PDF',
                    'material_type' => 'notation',
                    'file' => UploadedFile::fake()->create('partitur.pdf', 100, 'application/pdf'),
                ],
                [
                    'title' => 'Notasi PNG',
                    'material_type' => 'notation',
                    'file' => UploadedFile::fake()->image('notasi.png'),
                ],
                [
                    'title' => 'Notasi JPG',
                    'material_type' => 'notation',
                    'file' => UploadedFile::fake()->image('notasi.jpg'),
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $this->assertDatabaseCount('song_materials', 3);

        $materials = SongMaterial::query()->whereIn('title', ['Partitur PDF', 'Notasi PNG', 'Notasi JPG'])->get();

        $this->assertCount(3, $materials);
        $this->assertTrue($materials->every(fn (SongMaterial $material): bool => $material->file_path !== null));
        $publicDisk = Storage::disk('public');
        $this->assertCount(3, $publicDisk->allFiles());
        $this->assertSame([], $publicDisk->allDirectories());
    }

    public function test_material_uploads_with_duplicate_names_do_not_overwrite_each_other(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Notasi Pertama',
                    'material_type' => 'notation',
                    'file' => UploadedFile::fake()->create('notasi.pdf', 100, 'application/pdf'),
                ],
                [
                    'title' => 'Notasi Kedua',
                    'material_type' => 'document',
                    'file' => UploadedFile::fake()->create('notasi.pdf', 100, 'application/pdf'),
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $this->assertDatabaseCount('song_materials', 2);

        $filePaths = SongMaterial::query()
            ->whereIn('title', ['Notasi Pertama', 'Notasi Kedua'])
            ->pluck('file_path')
            ->all();

        $this->assertCount(2, array_unique($filePaths));
        $this->assertCount(2, Storage::disk('public')->allFiles());
        $this->assertSame([], Storage::disk('public')->allDirectories());
    }

    public function test_unapproved_document_extensions_are_rejected(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->from(route('admin.songs.create'))->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Dokumen DOCX',
                    'material_type' => 'document',
                    'file' => UploadedFile::fake()->create(
                        'dokumen.docx',
                        100,
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                    ),
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.create'));
        $response->assertSessionHasErrors('materials.0.file');
        $this->assertDatabaseCount('songs', 0);
    }

    public function test_video_material_is_saved_as_an_external_url(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');
        $videoUrl = 'https://youtu.be/example123';

        $response = $this->actingAs($pembina)->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Panduan Video',
                    'material_type' => 'video',
                    'url' => $videoUrl,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $this->assertDatabaseHas('song_materials', [
            'title' => 'Panduan Video',
            'material_type' => 'video',
            'file_path' => null,
            'url' => $videoUrl,
        ]);

        $song = Song::query()->where('title', 'Manuk Dadali')->firstOrFail();

        $this->actingAs($pembina)
            ->get(route('admin.songs.show', $song))
            ->assertOk()
            ->assertSee($videoUrl);

        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($anggota)
            ->get(route('anggota.songs.show', $song))
            ->assertOk()
            ->assertSee($videoUrl);
    }

    public function test_replacing_a_material_file_with_a_video_url_deletes_the_old_file(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');
        Storage::disk('public')->put('song-materials/existing/notasi.pdf', 'notasi');
        $song = $this->createSong($pembina);
        $material = $song->materials()->create([
            'title' => 'Notasi lama',
            'material_type' => 'notation',
            'file_path' => Storage::disk('public')->url('song-materials/existing/notasi.pdf'),
        ]);
        $videoUrl = 'https://youtu.be/example123';

        $response = $this->actingAs($pembina)->put(route('admin.songs.update', $song), [
            'title' => $song->title,
            'materials' => [
                [
                    'id' => $material->id,
                    'title' => 'Video panduan',
                    'material_type' => 'video',
                    'url' => $videoUrl,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('song_materials', [
            'id' => $material->id,
            'file_path' => null,
            'url' => $videoUrl,
        ]);
        Storage::disk('public')->assertMissing('song-materials/existing/notasi.pdf');
    }

    public function test_existing_video_file_can_be_kept_without_a_new_upload(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');
        Storage::disk('public')->put('song-materials/existing/video.mp4', 'video');
        $song = $this->createSong($pembina);
        $fileUrl = Storage::disk('public')->url('song-materials/existing/video.mp4');
        $material = $song->materials()->create([
            'title' => 'Video lama',
            'material_type' => 'video',
            'file_path' => $fileUrl,
        ]);

        $response = $this->actingAs($pembina)->put(route('admin.songs.update', $song), [
            'title' => $song->title,
            'materials' => [
                [
                    'id' => $material->id,
                    'title' => 'Video lama',
                    'material_type' => 'video',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('song_materials', [
            'id' => $material->id,
            'file_path' => $fileUrl,
            'url' => null,
        ]);
        Storage::disk('public')->assertExists('song-materials/existing/video.mp4');
    }

    public function test_video_material_rejects_non_http_urls(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->from(route('admin.songs.create'))->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'URL Tidak Valid',
                    'material_type' => 'video',
                    'url' => 'javascript:alert(1)',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.create'));
        $response->assertSessionHasErrors('materials.0.url');
        $this->assertDatabaseCount('songs', 0);
    }

    public function test_material_file_larger_than_twenty_megabytes_is_rejected(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');

        $response = $this->actingAs($pembina)->from(route('admin.songs.create'))->post(route('admin.songs.store'), [
            'title' => 'Manuk Dadali',
            'materials' => [
                [
                    'title' => 'Notasi',
                    'material_type' => 'notation',
                    'file' => UploadedFile::fake()->create('notasi.pdf', 20481, 'application/pdf'),
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.songs.create'));
        $response->assertSessionHasErrors('materials.0.file');
        $this->assertDatabaseCount('songs', 0);
    }

    public function test_removing_material_deletes_its_record_and_uploaded_file(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');
        Storage::disk('public')->put('song-materials/existing/notasi.pdf', 'notasi');
        $song = $this->createSong($pembina);
        $material = $song->materials()->create([
            'title' => 'Notasi lama',
            'material_type' => 'notation',
            'file_path' => Storage::disk('public')->url('song-materials/existing/notasi.pdf'),
        ]);

        $response = $this->actingAs($pembina)->put(route('admin.songs.update', $song), [
            'title' => $song->title,
            'materials' => [],
        ]);

        $response->assertRedirect(route('admin.songs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('song_materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing('song-materials/existing/notasi.pdf');
    }

    public function test_deleting_a_song_removes_its_materials_and_uploaded_files(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        Storage::fake('public');
        Storage::disk('public')->put('song-materials/existing/video.mp4', 'video');
        $song = $this->createSong($pembina);
        $song->materials()->create([
            'title' => 'Video latihan',
            'material_type' => 'video',
            'file_path' => Storage::disk('public')->url('song-materials/existing/video.mp4'),
        ]);

        $response = $this->actingAs($pembina)->delete(route('admin.songs.destroy', $song));

        $response->assertRedirect(route('admin.songs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('songs', ['id' => $song->id]);
        $this->assertDatabaseMissing('song_materials', ['song_id' => $song->id]);
        Storage::disk('public')->assertMissing('song-materials/existing/video.mp4');
    }

    public function test_song_pages_require_authentication(): void
    {
        $response = $this->get(route('anggota.songs.index'));

        $response->assertRedirect(route('login'));
    }

    private function createSong(User $creator, array $attributes = []): Song
    {
        return Song::create(array_merge([
            'title' => 'Lagu Uji',
            'origin' => 'Jawa Barat',
            'difficulty' => 'beginner',
            'description' => null,
            'created_by' => $creator->id,
        ], $attributes));
    }
}
