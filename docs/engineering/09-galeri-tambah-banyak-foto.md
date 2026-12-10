## Objective

Pengelola dapat mengunggah banyak foto dokumentasi sekaligus (`photos[]`) beserta keterangan opsional pada halaman detail galeri, serta menghapus foto tambahan secara satuan, sehingga satu album galeri dapat memuat banyak foto kegiatan tanpa harus membuat entri galeri baru berulang kali.

**Referensi:** Penambahan fitur multi-foto pada detail galeri kegiatan Swara.

## Acceptance Criteria

- [x] Pengelola dapat mengunggah banyak foto sekaligus (`photos[]`) di halaman detail galeri
- [x] Pengelola dapat menghapus foto tambahan secara satuan di halaman detail galeri
- [x] Anggota dapat melihat daftar foto dokumentasi tambahan pada halaman detail galeri
- [x] Halaman daftar galeri menampilkan badge `+N foto` jika galeri memiliki foto tambahan
- [x] Menghapus galeri utama otomatis menghapus seluruh file foto tambahannya dari storage

**Out of scope:** Edit caption foto tambahan setelah diunggah, drag-and-drop urutan foto.

---

## Table

**Table name:** `gallery_photos`
**Model:** `App\Models\GalleryPhoto`
**Migration:** `2026_12_10_000001_create_gallery_photos_table.php`
**Relasi:** `Gallery hasMany GalleryPhoto` (`photos()`), `GalleryPhoto belongsTo Gallery`

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | Primary key |
| `gallery_id` | `foreignId` | No | - | Relasi ke tabel `galleries` (`cascadeOnDelete`) |
| `file_path` | `string` | No | - | Path file foto tambahan di disk `public` |
| `caption` | `string` | Yes | `null` | Keterangan opsional foto tambahan |
| `created_at` | `timestamp` | Yes | `null` | Waktu dibuat |
| `updated_at` | `timestamp` | Yes | `null` | Waktu diperbarui |

---

## Controller & Route

**Controller:**
- `App\Http\Controllers\Admin\GalleryController@storePhotos`
- `App\Http\Controllers\Admin\GalleryController@destroyPhoto`
- `App\Http\Controllers\Admin\GalleryController@show` & `destroy`
- `App\Http\Controllers\Anggota\GalleryController@show`

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `POST` | `/admin/galleries/{gallery}/photos` | `admin.galleries.photos.store` | `auth`, `role:admin,pembina,pengurus` |
| `DELETE` | `/admin/galleries/{gallery}/photos/{galleryPhoto}` | `admin.galleries.photos.destroy` | `auth`, `role:admin,pembina,pengurus` (`scopeBindings`) |

**Validasi (`storePhotos`):**
- `photos`: `required`, `array`
- `photos.*`: `image`, `mimes:jpg,jpeg,png,webp`, `max:2048`
- `caption`: `nullable`, `string`, `max:255`

**Hak akses:** Hanya `admin`, `pembina`, dan `pengurus` yang dapat menambah/menghapus foto tambahan; `anggota` hanya dapat melihat.

---

## View (Blade)

**File:**
- `resources/views/admin/galleries/show.blade.php`
- `resources/views/anggota/galleries/show.blade.php`
- `resources/views/admin/galleries/index.blade.php`
- `resources/views/anggota/galleries/index.blade.php`

**Komponen:**
- Form **Tambah Foto Dokumentasi** (`multiple` file input `photos[]` + input `caption`) pada detail galeri admin
- Grid foto tambahan dengan tombol hapus per foto pada detail galeri admin
- Grid **Foto Dokumentasi Lainnya** pada detail galeri anggota
- Badge `+N foto` pada kartu galeri di halaman index admin & anggota

---

## Flow

1. Pengelola membuka halaman detail galeri (`admin.galleries.show`).
2. Pengelola memilih satu atau banyak foto pada form **Tambah Foto Dokumentasi** dan mengisi `caption` (opsional), lalu klik **Simpan**.
3. `Admin\GalleryController@storePhotos` memvalidasi setiap file, menyimpannya ke disk `public`, lalu mencatatnya ke tabel `gallery_photos`.
4. Foto tambahan tampil di grid detail galeri; pengelola dapat menghapus foto tertentu via `destroyPhoto()` yang juga menghapus file fisiknya.
5. Jika galeri utama dihapus (`destroy()`), seluruh file foto tambahan ikut dihapus dari storage.

---

## Example

```php
// routes/web.php
Route::post('galleries/{gallery}/photos', [GalleryController::class, 'storePhotos'])
    ->name('galleries.photos.store');
Route::delete('galleries/{gallery}/photos/{galleryPhoto}', [GalleryController::class, 'destroyPhoto'])
    ->scopeBindings()
    ->name('galleries.photos.destroy');
```

```php
// app/Models/Gallery.php
public function photos(): HasMany
{
    return $this->hasMany(GalleryPhoto::class);
}
```

---

## Edge Cases

- Menghapus foto yang tidak termasuk dalam `{gallery}` ditolak oleh `scopeBindings()` (404).
- Mengunggah file selain gambar atau melebihi batas ukuran ditolak oleh validasi.
- Menghapus galeri utama harus membersihkan seluruh file di `gallery_photos` agar tidak menjadi file yatim (*orphan files*) di storage.

---

## Testing

- [x] `GalleryTest::test_pengelola_can_add_and_delete_multiple_photos_on_gallery_detail`
- [x] `php -l` lulus tanpa error sintaks pada seluruh file terkait
- [x] `php artisan migrate --force` sukses menjalankan `2026_12_10_000001_create_gallery_photos_table.php`

---

## Deployment

- [x] Jalankan `php artisan migrate --force`
- [x] Pastikan symlink `php artisan storage:link` sudah aktif
- [x] `php artisan optimize:clear`
- **Rollback:** `php artisan migrate:rollback --step=1`, hapus route `galleries.photos.*` dan method terkait.

---

## Changelog & Catatan

- `[Tanggal]`: Dokumen dibuat, status Todo
- `[Tanggal]`: Migrasi `gallery_photos`, model `GalleryPhoto`, controller, view, dan test selesai, dipindah ke Done

---

## Definition of Done

- [x] Sesuai acceptance criteria
- [x] Migrasi & lint terverifikasi
- [x] Dokumen ini diperbarui
