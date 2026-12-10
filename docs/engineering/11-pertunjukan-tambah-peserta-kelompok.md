## Objective

Pengelola dapat menambahkan peserta pertunjukan sekaligus berdasarkan **1 kelompok penuh** (`group_id`) atau **memilih banyak anggota sekaligus** (`member_ids[]`) lewat checklist, selain penambahan anggota tunggal, sehingga pengisian daftar peserta pertunjukan jauh lebih cepat.

**Referensi:** Peningkatan UX penambahan peserta pada halaman Detail Pertunjukan Admin.

## Acceptance Criteria

- [x] Pengelola dapat menambahkan seluruh anggota dari 1 kelompok yang belum terdaftar sekaligus (`group_id`)
- [x] Pengelola dapat memilih banyak anggota sekaligus menggunakan checklist (`member_ids[]`)
- [x] Penambahan anggota tunggal (`member_id`) tetap didukung
- [x] Sistem mencegah duplikasi peserta yang sudah terdaftar pada pertunjukan tersebut
- [x] Halaman detail pertunjukan menyediakan pencarian real-time (nama, kelas, kelompok), penghitung jumlah terpilih, serta tombol **Pilih Semua** / **Batal Pilih**

**Out of scope:** Pengisian `role_in_performance` berbeda per anggota dalam sekali submit massal.

---

## Table

Tidak ada perubahan skema tabel. Menggunakan tabel `performances`, `performance_members`, `members`, dan `groups` yang sudah ada.

**Table name:** `performance_members`
**Model:** `App\Models\PerformanceMember`

---

## Controller & Route

**Controller:**
- `App\Http\Controllers\Admin\PerformanceController@show`
- `App\Http\Controllers\Admin\PerformanceMemberController@store`

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET` | `/admin/performances/{performance}` | `admin.performances.show` | `auth`, `role:admin,pembina,pengurus` |
| `POST` | `/admin/performances/{performance}/participants` | `admin.performances.participants.store` | `auth`, `role:admin,pembina,pengurus` |

**Validasi (`store`):**
- Mendukung `group_id` (opsional, exists di `groups`), `member_ids` (array ID anggota), atau `member_id` tunggal.
- Pengecekan duplikasi sebelum insert ke `performance_members`.

**Hak akses:** `admin`, `pembina`, dan `pengurus`.

---

## View (Blade)

**File:** `resources/views/admin/performances/show.blade.php`

**Komponen:**
- Panel **Tambah 1 Kelompok Sekaligus** (menampilkan `$availableGroups` beserta jumlah anggota yang belum terdaftar)
- Daftar **Pilih Anggota Manual** berbasis checklist yang dapat diklik langsung per baris
- Pencarian real-time (berdasarkan nama, kelas, kelompok), penghitung jumlah terpilih, serta tombol **Pilih Semua** / **Batal Pilih**

---

## Flow

1. Pengelola membuka halaman detail pertunjukan (`admin.performances.show`).
2. `Admin\PerformanceController@show` menyiapkan `$availableGroups` (kelompok yang masih memiliki anggota belum terdaftar beserta jumlahnya).
3. Pengelola memilih salah satu cara:
   - Memilih kelompok pada panel **Tambah 1 Kelompok Sekaligus**, atau
   - Mencentang banyak anggota pada daftar **Pilih Anggota Manual** (dapat difilter dengan pencarian real-time).
4. `Admin\PerformanceMemberController@store` memproses `group_id`, `member_ids[]`, atau `member_id`, melewati anggota yang sudah terdaftar, lalu menyimpan peserta baru ke `performance_members`.

---

## Example

```php
// routes/web.php
Route::get('performances/{performance}', [PerformanceController::class, 'show'])
    ->name('performances.show');
Route::post('performances/{performance}/participants', [PerformanceMemberController::class, 'store'])
    ->name('performances.participants.store');
```

---

## Edge Cases

- Jika seluruh anggota dalam suatu kelompok sudah terdaftar pada pertunjukan, kelompok tersebut tidak muncul di `$availableGroups`.
- Jika sebagian anggota yang dipilih sudah terdaftar sebelumnya, sistem hanya menambahkan yang belum terdaftar tanpa menimbulkan error duplikasi.

---

## Testing

- [x] `php -l` lulus tanpa error sintaks pada `Admin\PerformanceController.php` dan `Admin\PerformanceMemberController.php`
- [x] Verifikasi manual tambah peserta per kelompok, multi-select checklist, pencarian real-time, dan pencegahan duplikasi

---

## Deployment

- [x] Tidak memerlukan migrasi database baru
- [x] `php artisan view:clear` / `php artisan optimize:clear`
- **Rollback:** Kembalikan `Admin\PerformanceController.php`, `Admin\PerformanceMemberController.php`, dan `admin/performances/show.blade.php` ke commit sebelumnya.

---

## Changelog & Catatan

- `[Tanggal]`: Dokumen dibuat, status Todo
- `[Tanggal]`: Fitur tambah peserta per kelompok dan multi-checklist selesai, dipindah ke Done

---

## Definition of Done

- [x] Sesuai acceptance criteria
- [x] Lint terverifikasi
- [x] Dokumen ini diperbarui
