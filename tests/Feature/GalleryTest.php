<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Performance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_can_upload_edit_and_delete_gallery_with_optional_performance(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $performance = Performance::create([
            'title' => 'Pentas Seni 2026',
            'event_date' => '2026-12-20',
            'location' => 'Aula Sekolah',
            'created_by' => $admin->id,
        ]);

        $file = UploadedFile::fake()->image('pentas.jpg');

        $storeResponse = $this->actingAs($admin)->post(route('admin.galleries.store'), [
            'title' => 'Foto Pentas Seni',
            'description' => 'Dokumentasi panggung',
            'performance_id' => $performance->id,
            'file' => $file,
        ]);

        $storeResponse->assertRedirect(route('admin.galleries.index'));
        $gallery = Gallery::where('title', 'Foto Pentas Seni')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->file_path);

        $this->actingAs($admin)->get(route('admin.galleries.show', $gallery))->assertOk();

        $updateResponse = $this->actingAs($admin)->put(route('admin.galleries.update', $gallery), [
            'title' => 'Foto Pentas Seni Diperbarui',
            'description' => 'Keterangan baru',
            'performance_id' => $performance->id,
        ]);

        $updateResponse->assertRedirect(route('admin.galleries.index'));
        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'title' => 'Foto Pentas Seni Diperbarui',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.galleries.destroy', $gallery));
        $deleteResponse->assertRedirect(route('admin.galleries.index'));
        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
    }

    public function test_anggota_can_view_galleries_but_cannot_manage_them(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anggota = User::factory()->create(['role' => 'anggota']);

        $gallery = Gallery::create([
            'title' => 'Latihan Bersama',
            'file_path' => 'galleries/sample.jpg',
            'uploaded_by' => $admin->id,
        ]);

        $this->actingAs($anggota)->get(route('anggota.galleries.index'))->assertOk()->assertSee('Latihan Bersama');
        $this->actingAs($anggota)->get(route('anggota.galleries.show', $gallery))->assertOk();
        $this->actingAs($anggota)->get(route('admin.galleries.index'))->assertForbidden();
    }

    public function test_pengelola_can_add_and_delete_multiple_photos_on_gallery_detail(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $gallery = Gallery::create([
            'title' => 'Konser Angklung',
            'file_path' => 'galleries/cover.jpg',
            'uploaded_by' => $admin->id,
        ]);

        $photo1 = UploadedFile::fake()->image('foto1.jpg');
        $photo2 = UploadedFile::fake()->image('foto2.png');

        $storeResponse = $this->actingAs($admin)->post(route('admin.galleries.photos.store', $gallery), [
            'photos' => [$photo1, $photo2],
            'caption' => 'Dokumentasi panggung',
        ]);

        $storeResponse->assertRedirect(route('admin.galleries.show', $gallery));
        $this->assertCount(2, $gallery->fresh()->photos);

        $savedPhoto = GalleryPhoto::where('gallery_id', $gallery->id)->firstOrFail();
        Storage::disk('public')->assertExists($savedPhoto->file_path);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.galleries.photos.destroy', [$gallery, $savedPhoto]));
        $deleteResponse->assertRedirect(route('admin.galleries.show', $gallery));
        $this->assertDatabaseMissing('gallery_photos', ['id' => $savedPhoto->id]);
        Storage::disk('public')->assertMissing($savedPhoto->file_path);
    }
}
