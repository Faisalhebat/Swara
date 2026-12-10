<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery items for members.
     */
    public function index(): View
    {
        $galleries = Gallery::with(['uploader', 'performance'])
            ->withCount('photos')
            ->latest()
            ->paginate(10);

        return view('anggota.galleries.index', compact('galleries'));
    }

    /**
     * Display the specified gallery item for members.
     */
    public function show(Gallery $gallery): View
    {
        $gallery->load(['uploader', 'performance', 'photos']);

        return view('anggota.galleries.show', compact('gallery'));
    }
}
