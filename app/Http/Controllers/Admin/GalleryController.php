<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Performance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery items.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $galleries = Gallery::with(['uploader', 'performance'])
            ->withCount('photos')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries', 'search'));
    }

    /**
     * Show the form for creating a new gallery item.
     */
    public function create(): View
    {
        $performances = Performance::orderBy('event_date', 'desc')->get();

        return view('admin.galleries.create', compact('performances'));
    }

    /**
     * Store a newly created gallery item in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'performance_id' => ['nullable', 'exists:performances,id'],
        ]);

        $filePath = $request->file('file')->store('galleries', 'public');

        Gallery::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'uploaded_by' => Auth::id(),
            'performance_id' => $validated['performance_id'] ?? null,
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Dokumentasi galeri berhasil diunggah.');
    }

    /**
     * Display the specified gallery item.
     */
    public function show(Gallery $gallery): View
    {
        $gallery->load(['uploader', 'performance', 'photos']);

        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified gallery item.
     */
    public function edit(Gallery $gallery): View
    {
        $performances = Performance::orderBy('event_date', 'desc')->get();

        return view('admin.galleries.edit', compact('gallery', 'performances'));
    }

    /**
     * Update the specified gallery item in storage.
     */
    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'performance_id' => ['nullable', 'exists:performances,id'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'performance_id' => $validated['performance_id'] ?? null,
        ];

        if ($request->hasFile('file')) {
            if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
                Storage::disk('public')->delete($gallery->file_path);
            }
            $data['file_path'] = $request->file('file')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Dokumentasi galeri berhasil diperbarui.');
    }

    /**
     * Store additional photos for the specified gallery item.
     */
    public function storePhotos(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $count = 0;
        foreach ($request->file('photos', []) as $photoFile) {
            $filePath = $photoFile->store('galleries', 'public');
            $gallery->photos()->create([
                'file_path' => $filePath,
                'caption' => $validated['caption'] ?? null,
            ]);
            $count++;
        }

        return redirect()->route('admin.galleries.show', $gallery)
            ->with('success', "{$count} foto berhasil ditambahkan ke dokumentasi.");
    }

    /**
     * Remove a specific photo from the specified gallery item.
     */
    public function destroyPhoto(Gallery $gallery, GalleryPhoto $photo): RedirectResponse
    {
        abort_if($photo->gallery_id !== $gallery->id, 404);

        if ($photo->file_path && Storage::disk('public')->exists($photo->file_path)) {
            Storage::disk('public')->delete($photo->file_path);
        }

        $photo->delete();

        return redirect()->route('admin.galleries.show', $gallery)
            ->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    /**
     * Remove the specified gallery item from storage.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
            Storage::disk('public')->delete($gallery->file_path);
        }

        foreach ($gallery->photos as $photo) {
            if ($photo->file_path && Storage::disk('public')->exists($photo->file_path)) {
                Storage::disk('public')->delete($photo->file_path);
            }
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }
}
