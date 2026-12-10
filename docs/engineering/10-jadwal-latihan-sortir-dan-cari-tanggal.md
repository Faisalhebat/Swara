## Objective

Pengelola dapat menyortir daftar jadwal latihan berdasarkan tanggal (terlama ke terbaru atau terbaru ke terlama) serta mencari jadwal berdasarkan tanggal spesifik, agar pencarian sesi latihan tertentu menjadi lebih cepat dan praktis.

**Referensi:** Peningkatan fitur filter dan sortir pada halaman Jadwal Latihan Admin.

## Acceptance Criteria

- [x] Pengelola dapat memilih urutan tanggal (`Terlama → Terbaru` atau `Terbaru → Terlama`)
- [x] Pengelola dapat memfilter jadwal latihan berdasarkan tanggal spesifik (`date`)
- [x] Tombol **Reset** muncul saat filter/sortir aktif untuk mengembalikan tampilan awal
- [x] Parameter filter dan sortir tetap terjaga saat berpindah halaman pagination (`withQueryString`)

**Out of scope:** Filter rentang tanggal (`start_date` – `end_date`), sortir berdasarkan kolom lain selain tanggal.

---

## Table

Tidak ada perubahan skema tabel. Menggunakan tabel `practice_sessions` yang sudah ada.

**Table name:** `practice_sessions`
**Model:** `App\Models\PracticeSession`

---

## Controller & Route

**Controller:** `App\Http\Controllers\Admin\PracticeSessionController@index`

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET` | `/admin/practice-sessions` | `admin.practice-sessions.index` | `auth`, `role:admin,pembina,pengurus` |

**Parameter Query:**
- `search`: kata kunci pencarian `title` atau `location`
- `date`: tanggal spesifik (`YYYY-MM-DD`) difilter dengan `whereDate('practice_date', $date)`
- `sort`: arah urutan (`asc` atau `desc`) pada `orderBy('practice_date', $sort)`

**Hak akses:** `admin`, `pembina`, dan `pengurus`.

---

## View (Blade)

**File:** `resources/views/admin/practice-sessions/index.blade.php`

**Komponen:**
- Input tanggal `<input type="date" name="date">`
- Dropdown sortir tanggal (`Tanggal: Terlama → Terbaru` / `Terbaru → Terlama`) di sebelah tombol **Cari Jadwal**
- Tombol **Reset** yang tampil ketika filter aktif

---

## Flow

1. Pengelola membuka halaman daftar jadwal latihan (`admin.practice-sessions.index`).
2. Pengelola memilih tanggal pada input `date` dan/atau memilih urutan `sort` (`asc`/`desc`), lalu klik **Cari Jadwal**.
3. `Admin\PracticeSessionController@index` menerapkan `whereDate('practice_date', $date)` (jika diisi) dan `orderBy('practice_date', $sort)`.
4. Daftar jadwal tampil sesuai urutan dan tanggal yang dipilih; pengelola dapat menekan tombol **Reset** untuk menghapus filter.

---

## Example

```php
// app/Http/Controllers/Admin/PracticeSessionController.php
$sort = $request->string('sort')->lower()->value() === 'desc' ? 'desc' : 'asc';
$date = $request->string('date')->trim()->value();

$sessions = PracticeSession::withCount([
    'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
])
    ->when($search !== '', function ($query) use ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        });
    })
    ->when($date !== '', fn ($query) => $query->whereDate('practice_date', $date))
    ->orderBy('practice_date', $sort)
    ->paginate(10)
    ->withQueryString();
```

---

## Edge Cases

- Jika parameter `sort` diisi nilai selain `asc`/`desc` melalui URL, sistem otomatis fallback ke `asc`.
- Jika input `date` dikosongkan, filter tanggal tidak diterapkan dan seluruh jadwal tetap tampil sesuai pencarian teks & urutan.

---

## Testing

- [x] `php -l` lulus tanpa error sintaks pada `Admin\PracticeSessionController.php`
- [x] Verifikasi manual filter tanggal, sortir `asc`/`desc`, dan tombol Reset pada halaman `admin.practice-sessions.index`

---

## Deployment

- [x] Tidak memerlukan migrasi database baru
- [x] `php artisan view:clear` / `php artisan optimize:clear`
- **Rollback:** Kembalikan `Admin\PracticeSessionController@index` dan `admin/practice-sessions/index.blade.php` ke commit sebelumnya.

---

## Changelog & Catatan

- `[Tanggal]`: Dokumen dibuat, status Todo
- `[Tanggal]`: Penambahan filter `date`, sortir `asc`/`desc`, dan tombol Reset selesai, dipindah ke Done

---

## Definition of Done

- [x] Sesuai acceptance criteria
- [x] Lint terverifikasi
- [x] Dokumen ini diperbarui
