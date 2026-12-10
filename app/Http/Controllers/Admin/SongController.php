<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\SongMaterial;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class SongController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $origin = $request->string('origin')->trim()->value();
        $difficulty = $request->string('difficulty')->trim()->value();
        $difficulties = [
            'beginner' => 'Pemula',
            'intermediate' => 'Menengah',
            'advanced' => 'Lanjutan',
        ];

        $songs = Song::withCount('materials')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($origin !== '', fn ($query) => $query->where('origin', $origin))
            ->when(isset($difficulties[$difficulty]), fn ($query) => $query->where('difficulty', $difficulty))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $origins = Song::query()
            ->whereNotNull('origin')
            ->where('origin', '<>', '')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');

        return view('admin.songs.index', compact('songs', 'search', 'origin', 'difficulty', 'origins', 'difficulties'));
    }

    public function create(): View
    {
        return view('admin.songs.create', [
            'song' => null,
            'difficulties' => [
                'beginner' => 'Pemula',
                'intermediate' => 'Menengah',
                'advanced' => 'Lanjutan',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $this->validateSongData($request);
        $uploadedFiles = [];

        try {
            DB::beginTransaction();

            $song = Song::create([
                'title' => $validatedData['title'],
                'origin' => $validatedData['origin'] ?? null,
                'difficulty' => $validatedData['difficulty'] ?? null,
                'description' => $validatedData['description'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validatedData['materials'] ?? [] as $materialData) {
                $fileUrl = null;

                if (isset($materialData['file'])) {
                    $fileUrl = $this->storeMaterialFile($materialData['file']);
                    $uploadedFiles[] = $fileUrl;
                }

                SongMaterial::create([
                    'song_id' => $song->id,
                    'title' => $materialData['title'],
                    'material_type' => $materialData['material_type'],
                    'file_path' => $fileUrl,
                    'url' => $materialData['url'] ?? null,
                    'description' => $materialData['description'] ?? null,
                ]);
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            $this->deleteMaterialFiles($uploadedFiles);
            Log::error('Gagal menyimpan lagu dan materi.', ['exception' => $exception]);

            return redirect()->back()->withInput()->with('error', 'Lagu gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil ditambahkan.');
    }

    public function show(Song $song): View
    {
        $song->load('materials');

        return view('admin.songs.show', compact('song'));
    }

    public function edit(Song $song): View
    {
        $song->load('materials');

        return view('admin.songs.edit', [
            'song' => $song,
            'difficulties' => [
                'beginner' => 'Pemula',
                'intermediate' => 'Menengah',
                'advanced' => 'Lanjutan',
            ],
        ]);
    }

    public function update(Request $request, Song $song): RedirectResponse
    {
        $validatedData = $this->validateSongData($request, $song);
        $materials = $validatedData['materials'] ?? [];
        $existingMaterials = $song->materials()->get()->keyBy('id');
        $retainedIds = collect($materials)
            ->pluck('id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();
        $removedMaterials = $existingMaterials
            ->reject(fn (SongMaterial $material) => in_array($material->id, $retainedIds, true));
        $oldFiles = $removedMaterials->pluck('file_path')->filter()->all();
        $newFiles = [];

        try {
            DB::beginTransaction();

            $song->update([
                'title' => $validatedData['title'],
                'origin' => $validatedData['origin'] ?? null,
                'difficulty' => $validatedData['difficulty'] ?? null,
                'description' => $validatedData['description'] ?? null,
            ]);

            foreach ($materials as $materialData) {
                $materialId = isset($materialData['id']) ? (int) $materialData['id'] : null;
                $material = $materialId ? $existingMaterials->get($materialId) : null;
                $fileUrl = $material?->file_path;
                $materialUrl = $materialData['url'] ?? null;

                if (isset($materialData['file'])) {
                    $fileUrl = $this->storeMaterialFile($materialData['file']);
                    $newFiles[] = $fileUrl;

                    if ($material?->file_path) {
                        $oldFiles[] = $material->file_path;
                    }
                }

                if ($materialData['material_type'] === 'video' && $materialUrl !== null && $material?->file_path) {
                    $oldFiles[] = $material->file_path;
                    $fileUrl = null;
                }

                if ($materialData['material_type'] !== 'video') {
                    $materialUrl = null;
                }

                $attributes = [
                    'title' => $materialData['title'],
                    'material_type' => $materialData['material_type'],
                    'file_path' => $fileUrl,
                    'url' => $materialUrl,
                    'description' => $materialData['description'] ?? null,
                ];

                if ($material) {
                    $material->update($attributes);
                } else {
                    $song->materials()->create($attributes);
                }
            }

            foreach ($removedMaterials as $material) {
                $material->delete();
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            $this->deleteMaterialFiles($newFiles);
            Log::error('Gagal memperbarui lagu dan materi.', [
                'song_id' => $song->id,
                'exception' => $exception,
            ]);

            return redirect()->back()->withInput()->with('error', 'Perubahan lagu gagal disimpan. Silakan coba lagi.');
        }

        if (! $this->deleteMaterialFiles($oldFiles)) {
            return redirect()->route('admin.songs.index')
                ->with('error', 'Lagu berhasil diperbarui, tetapi sebagian file materi lama gagal dihapus.');
        }

        return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil diperbarui.');
    }

    public function destroy(Song $song): RedirectResponse
    {
        $fileUrls = $song->materials()->pluck('file_path')->filter()->all();

        try {
            DB::beginTransaction();
            $song->delete();
            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('Gagal menghapus lagu.', [
                'song_id' => $song->id,
                'exception' => $exception,
            ]);

            return redirect()->route('admin.songs.index')->with('error', 'Lagu gagal dihapus. Silakan coba lagi.');
        }

        if (! $this->deleteMaterialFiles($fileUrls)) {
            return redirect()->route('admin.songs.index')
                ->with('error', 'Lagu berhasil dihapus, tetapi sebagian file materi gagal dihapus.');
        }

        return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil dihapus.');
    }

    private function validateSongData(Request $request, ?Song $song = null): array
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'origin' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['nullable', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'description' => ['nullable', 'string'],
            'materials' => ['nullable', 'array'],
            'materials.*.id' => ['nullable', 'integer', 'distinct', 'exists:song_materials,id'],
            'materials.*.title' => ['required', 'string', 'max:255'],
            'materials.*.material_type' => ['required', Rule::in(['notation', 'video', 'document'])],
            'materials.*.file' => ['nullable', 'file', 'max:20480', 'mimes:pdf,png,jpg', 'extensions:pdf,png,jpg'],
            'materials.*.url' => ['nullable', 'url:http,https', 'max:255'],
            'materials.*.description' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul lagu wajib diisi.',
            'difficulty.in' => 'Tingkat kesulitan tidak valid.',
            'materials.*.title.required' => 'Judul setiap materi wajib diisi.',
            'materials.*.material_type.in' => 'Jenis materi tidak valid.',
            'materials.*.file.max' => 'Ukuran file materi maksimal 20 MB.',
            'materials.*.file.mimes' => 'Format file harus PDF, PNG, atau JPG.',
            'materials.*.file.extensions' => 'Ekstensi file harus PDF, PNG, atau JPG.',
            'materials.*.url.url' => 'URL video harus menggunakan alamat HTTP atau HTTPS yang valid.',
            'materials.*.url.max' => 'URL video maksimal 255 karakter.',
        ]);

        $existingMaterials = $song?->materials()->get()->keyBy('id') ?? collect();
        $errors = [];

        foreach ($validatedData['materials'] ?? [] as $index => $materialData) {
            $materialId = isset($materialData['id']) ? (int) $materialData['id'] : null;
            $material = $materialId ? $existingMaterials->get($materialId) : null;

            if ($materialId && ! $material) {
                $errors["materials.{$index}.id"][] = 'Materi yang dipilih bukan milik lagu ini.';

                continue;
            }

            $file = $materialData['file'] ?? null;
            $materialType = $materialData['material_type'];
            $materialUrl = $materialData['url'] ?? null;

            if ($materialType === 'video') {
                $hasLegacyVideoFile = $material?->material_type === 'video'
                    && $material->file_path !== null
                    && $material->url === null;

                if ($file) {
                    $errors["materials.{$index}.file"][] = 'Materi video harus menggunakan URL, bukan unggahan file.';
                }

                if (! $materialUrl && ! $hasLegacyVideoFile) {
                    $errors["materials.{$index}.url"][] = 'URL video wajib diisi.';
                }

                continue;
            }

            if ($materialUrl) {
                $errors["materials.{$index}.url"][] = 'URL hanya dapat digunakan untuk materi video.';
            }

            if (! $material && ! $file) {
                $errors["materials.{$index}.file"][] = 'File materi wajib diunggah.';

                continue;
            }

            if (! $file && $material && $material->material_type !== $materialType && $material->file_path) {
                $extension = strtolower(pathinfo((string) parse_url($material->file_path, PHP_URL_PATH), PATHINFO_EXTENSION));

                if (! in_array($extension, ['pdf', 'png', 'jpg'], true)) {
                    $errors["materials.{$index}.file"][] = 'Unggah file PDF, PNG, atau JPG untuk mengganti jenis materi.';
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $validatedData;
    }

    private function storeMaterialFile(UploadedFile $file): string
    {
        $originalName = basename(str_replace('\\', '/', $file->getClientOriginalName()));
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $baseName = Str::limit(pathinfo($originalName, PATHINFO_FILENAME), 130, '');
        $name = time().'_'.Str::uuid().'_'.$baseName.'.'.$extension;
        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');
        $storedPath = $publicDisk->putFileAs('', $file, $name);

        if ($storedPath === false) {
            throw new \RuntimeException('File materi tidak dapat disimpan.');
        }

        return $publicDisk->url($storedPath);
    }

    private function deleteMaterialFiles(array $fileUrls): bool
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        foreach (array_unique($fileUrls) as $fileUrl) {
            $urlPath = parse_url($fileUrl, PHP_URL_PATH);
            $diskUrlPath = parse_url($disk->url(''), PHP_URL_PATH);

            if (! is_string($urlPath) || ! is_string($diskUrlPath)) {
                Log::error('URL file materi tidak valid saat penghapusan.', ['file_url' => $fileUrl]);

                return false;
            }

            $prefix = rtrim($diskUrlPath, '/').'/';

            if (! str_starts_with($urlPath, $prefix)) {
                Log::error('URL file materi berada di luar disk publik.', ['file_url' => $fileUrl]);

                return false;
            }

            $path = substr($urlPath, strlen($prefix));

            if ($disk->exists($path) && ! $disk->delete($path)) {
                Log::error('File materi gagal dihapus dari disk publik.', ['path' => $path]);

                return false;
            }
        }

        return true;
    }
}
