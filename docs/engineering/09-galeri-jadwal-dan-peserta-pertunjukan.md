## Objective

Menggabungkan tiga peningkatan fitur pada sistem Swara:
1. **Galeri — Tambah Banyak Foto pada Halaman Detail:** Pengelola dapat mengunggah banyak foto dokumentasi sekaligus (`photos[]`) beserta keterangan opsional dan menghapus foto tambahan secara satuan.
2. **Jadwal Latihan — Sortir Tanggal & Cari Berdasarkan Tanggal:** Pengelola dapat menyortir jadwal latihan (`asc`/`desc`) dan mencari berdasarkan tanggal spesifik.
3. **Detail Pertunjukan — Tambah Peserta Berdasarkan Kelompok & Pilih Banyak Anggota:** Pengelola dapat menambahkan peserta sekaligus per kelompok (`group_id`) atau memilih banyak anggota via checklist (`member_ids[]`).

**Referensi:** Penambahan fitur lanjutan pada modul Galeri, Jadwal Latihan, dan Pertunjukan.

## Acceptance Criteria

- [x] Pengelola dapat mengunggah banyak foto (`photos[]`) dan menghapus foto tambahan pada detail galeri
- [x] Anggota dapat melihat foto dokumentasi tambahan pada detail galeri, dan index menampilkan badge `+N foto`
- [x] Pengelola dapat menyortir jadwal latihan (`Terlama → Terbaru` / `Terbaru → Terlama`) dan memfilter berdasarkan tanggal (`date`)
- [x] Tombol **Reset** tampil saat filter jadwal aktif
- [x] Pengelola dapat menambahkan peserta pertunjukan per kelompok (`group_id`), multi-checklist (`member_ids[]`), maupun tunggal (`member_id`) tanpa duplikasi
- [x] Pencarian real-time, penghitung terpilih, serta tombol **Pilih Semua** / **Batal Pilih** berfungsi pada daftar anggota pertunjukan

**Out of scope:** Edit caption foto tambahan setelah diunggah, filter rentang tanggal jadwal, dan pengisian peran berbeda per anggota saat submit massal.

---

## Table

**Table name:** `gallery_photos` (tabel baru untuk multi-foto galeri; `practice_sessions` dan `performance_members` tidak berubah skemanya)
**Model:** `App\Models\GalleryPhoto` (`Gallery hasMany GalleryPhoto`)
**Migration:** `2026_12_10_000001_create_gallery_photos_table.php`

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
- `App\Http\Controllers\Admin\GalleryController` (`storePhotos`, `destroyPhoto`, `show`, `destroy`)
- `App\Http\Controllers\Anggota\GalleryController` (`show`)
- `App\Http\Controllers\Admin\PracticeSessionController` (`index`)
- `App\Http\Controllers\Admin\PerformanceController` (`show`)
- `App\Http\Controllers\Admin\PerformanceMemberController` (`store`)

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `POST` | `/admin/galleries/{gallery}/photos` | `admin.galleries.photos.store` | `auth`, `role:admin,pembina,pengurus` |
| `DELETE` | `/admin/galleries/{gallery}/photos/{galleryPhoto}` | `admin.galleries.photos.destroy` | `auth`, `role:admin,pembina,pengurus` (`scopeBindings`) |
| `GET` | `/admin/practice-sessions` | `admin.practice-sessions.index` | `auth`, `role:admin,pembina,pengurus` |
| `GET` | `/admin/performances/{performance}` | `admin.performances.show` | `auth`, `role:admin,pembina,pengurus` |
| `POST` | `/admin/performances/{performance}/participants` | `admin.performances.participants.store` | `auth`, `role:admin,pembina,pengurus` |

**Validasi:**
- **Galeri:** `photos` (`required`, `array`), `photos.*` (`image`, `mimes:jpg,jpeg,png,webp`, `max:2048`), `caption` (`nullable`, `string`, `max:255`)
- **Jadwal Latihan:** parameter `date` (`whereDate`) dan `sort` (`asc`/`desc`)
- **Peserta Pertunjukan:** mendukung `group_id`, `member_ids[]`, atau `member_id` tunggal dengan pencegahan duplikasi

---

## View (Blade)

**File:**
- `resources/views/admin/galleries/show.blade.php` & `index.blade.php`
- `resources/views/anggota/galleries/show.blade.php` & `index.blade.php`
- `resources/views/admin/practice-sessions/index.blade.php`
- `resources/views/admin/performances/show.blade.php`

**Komponen:**
- Form **Tambah Foto Dokumentasi** (`multiple`) + grid foto tambahan dengan tombol hapus & badge `+N foto`
- Input tanggal `<input type="date" name="date">`, dropdown sortir tanggal, dan tombol **Reset**
- Panel **Tambah 1 Kelompok Sekaligus**, checklist **Pilih Anggota Manual**, pencarian real-time, dan tombol **Pilih Semua** / **Batal Pilih**

---

## Flow

1. **Galeri:** Pengelola mengunggah banyak foto sekaligus di detail galeri → `storePhotos()` menyimpan file ke disk `public` dan mencatat ke `gallery_photos` → foto tampil di grid admin & anggota.
2. **Jadwal Latihan:** Pengelola memilih tanggal `date` dan/atau urutan `sort` (`asc`/`desc`) → `PracticeSessionController@index` memfilter dan mengurutkan jadwal latihan.
3. **Peserta Pertunjukan:** Pengelola memilih 1 kelompok (`group_id`) atau mencentang banyak anggota (`member_ids[]`) → `PerformanceMemberController@store` melewati peserta yang sudah terdaftar dan menyimpan peserta baru ke `performance_members`.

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
// Admin\PracticeSessionController@index
$sort = $request->string('sort')->lower()->value() === 'desc' ? 'desc' : 'asc';
$date = $request->string('date')->trim()->value();
```

---

## Edge Cases

- Menghapus foto tambahan di luar `{gallery}` ditolak `scopeBindings()` (404).
- Menghapus galeri utama otomatis menghapus seluruh file foto tambahannya dari disk `public`.
- Parameter `sort` selain `asc`/`desc` otomatis fallback ke `asc`.
- Kelompok yang seluruh anggotanya sudah terdaftar tidak muncul di `$availableGroups`, dan duplikasi peserta dicegah saat submit.

---

## Testing

- [x] `GalleryTest::test_pengelola_can_add_and_delete_multiple_photos_on_gallery_detail`
- [x] `php artisan migrate --force` sukses menjalankan `2026_12_10_000001_create_gallery_photos_table.php`
- [x] `php -l` lulus tanpa error sintaks pada seluruh file PHP yang diubah/dibuat

---

## Deployment

- [x] Jalankan `php artisan migrate --force`
- [x] Pastikan symlink `php artisan storage:link` aktif
- [x] `php artisan optimize:clear`
- **Rollback:** `php artisan migrate:rollback --step=1` dan kembalikan controller/view/route terkait ke commit sebelumnya.

---

## Changelog & Catatan

- `[Tanggal]`: Dokumen dibuat, status Todo
- `[Tanggal]`: Ketiga fitur (Multi-foto Galeri, Sortir & Cari Tanggal Latihan, Tambah Peserta Pertunjukan Kelompok/Multi-checklist) selesai, dipindah ke Done

---

## Definition of Done

- [x] Sesuai acceptance criteria
- [x] Migrasi & lint terverifikasi
- [x] Dokumen ini diperbarui
